<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $startDate = $request->string('start_date')->toString() ?: now()->startOfMonth()->toDateString();
        $endDate = $request->string('end_date')->toString() ?: now()->toDateString();
        $destinationId = $request->integer('destination_id');
        $status = trim((string) $request->string('status'));

        $baseQuery = Booking::query()
            ->with(['destination', 'user', 'latestPayment'])
            ->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59']);

        if ($destinationId) {
            $baseQuery->where('destination_id', $destinationId);
        }

        if ($status !== '') {
            $baseQuery->where('status', $status);
        }

        $bookings = (clone $baseQuery)->latest()->paginate(15)->withQueryString();

        $paidQuery = (clone $baseQuery)->whereIn('status', [Booking::STATUS_PAID, Booking::STATUS_COMPLETED]);

        $summary = [
            'total_bookings' => (clone $baseQuery)->count(),
            'paid_bookings' => (clone $paidQuery)->count(),
            'total_tickets' => (int) (clone $paidQuery)->sum('quantity'),
            'total_revenue' => (int) (clone $paidQuery)->sum('total_amount'),
        ];

        $destinations = Destination::query()->orderBy('name')->get();

        return view('admin.reports.index', compact(
            'bookings',
            'summary',
            'destinations',
            'startDate',
            'endDate',
            'destinationId',
            'status'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $startDate = $request->string('start_date')->toString() ?: now()->startOfMonth()->toDateString();
        $endDate = $request->string('end_date')->toString() ?: now()->toDateString();
        $destinationId = $request->integer('destination_id');
        $status = trim((string) $request->string('status'));

        $query = Booking::query()
            ->with(['destination', 'user', 'latestPayment'])
            ->whereBetween('created_at', [$startDate.' 00:00:00', $endDate.' 23:59:59'])
            ->when($destinationId, fn ($q) => $q->where('destination_id', $destinationId))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest();

        $filename = "laporan-wisatakita-{$startDate}-sd-{$endDate}.csv";

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Kode Pemesanan',
                'Tanggal Pesan',
                'Pelanggan',
                'Destinasi',
                'Tanggal Kunjungan',
                'Jumlah Tiket',
                'Total Harga (Rp)',
                'Status Pemesanan',
                'Status Pembayaran',
            ]);

            $query->chunk(200, function ($rows) use ($handle) {
                foreach ($rows as $booking) {
                    fputcsv($handle, [
                        $booking->booking_code,
                        $booking->created_at->format('Y-m-d H:i'),
                        $booking->visitor_name,
                        $booking->destination?->name,
                        $booking->visit_date->format('Y-m-d'),
                        $booking->quantity,
                        $booking->total_amount,
                        $booking->statusLabel(),
                        $booking->latestPayment?->statusLabel() ?? '-',
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
