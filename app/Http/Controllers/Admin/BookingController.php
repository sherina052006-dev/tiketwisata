<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Destination;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(private readonly BookingService $bookingService)
    {
    }

    public function index(Request $request): View
    {
        $status = trim((string) $request->string('status'));
        $destinationId = $request->integer('destination_id');
        $search = trim((string) $request->string('q'));

        $query = Booking::query()
            ->with(['user', 'destination', 'latestPayment', 'ticket'])
            ->latest();

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($destinationId) {
            $query->where('destination_id', $destinationId);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhere('visitor_name', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        $bookings = $query->paginate(12)->withQueryString();
        $destinations = Destination::query()->orderBy('name')->get();

        return view('admin.bookings.index', compact('bookings', 'destinations', 'status', 'destinationId', 'search'));
    }

    public function show(Booking $booking): View
    {
        $booking->load(['user', 'destination.category', 'payments.verifier', 'ticket.validator']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        $this->bookingService->cancelBooking($booking);

        return back()->with('success', "Pemesanan {$booking->booking_code} berhasil dibatalkan.");
    }
}
