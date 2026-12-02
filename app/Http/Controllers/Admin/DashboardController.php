<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Destination;
use App\Models\Payment;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalUsers = User::query()->count();
        $totalDestinations = Destination::query()->count();
        $totalBookings = Booking::query()->count();
        $totalRevenue = (int) Booking::query()
            ->whereIn('status', [Booking::STATUS_PAID, Booking::STATUS_COMPLETED])
            ->sum('total_amount');
        $pendingVerifications = Payment::query()
            ->where('status', Payment::STATUS_PENDING_VERIFICATION)
            ->count();

        // Build 7-day booking and revenue series for Chart.js
        $chartLabels = [];
        $chartBookings = [];
        $chartRevenue = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dateString = $date->toDateString();
            $chartLabels[] = $date->translatedFormat('d M');

            $chartBookings[] = Booking::query()
                ->whereDate('created_at', $dateString)
                ->count();

            $chartRevenue[] = (int) Booking::query()
                ->whereDate('created_at', $dateString)
                ->whereIn('status', [Booking::STATUS_PAID, Booking::STATUS_COMPLETED])
                ->sum('total_amount');
        }

        $recentBookings = Booking::query()
            ->with(['user', 'destination', 'latestPayment'])
            ->latest()
            ->take(6)
            ->get();

        $pendingPayments = Payment::query()
            ->with(['booking.user', 'booking.destination'])
            ->where('status', Payment::STATUS_PENDING_VERIFICATION)
            ->latest('uploaded_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalDestinations',
            'totalBookings',
            'totalRevenue',
            'pendingVerifications',
            'chartLabels',
            'chartBookings',
            'chartRevenue',
            'recentBookings',
            'pendingPayments'
        ));
    }
}
