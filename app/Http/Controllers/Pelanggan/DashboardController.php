<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $totalBookings = $user->bookings()->count();
        $awaitingCount = $user->bookings()
            ->whereIn('status', [Booking::STATUS_PENDING_PAYMENT, Booking::STATUS_AWAITING_VERIFICATION])
            ->count();
        $activeTicketsCount = Ticket::query()
            ->whereHas('booking', fn ($q) => $q->where('user_id', $user->id)->where('status', Booking::STATUS_PAID))
            ->where('status', Ticket::STATUS_ACTIVE)
            ->count();
        $totalSpent = (int) $user->bookings()
            ->whereIn('status', [Booking::STATUS_PAID, Booking::STATUS_COMPLETED])
            ->sum('total_amount');

        $recentBookings = $user->bookings()
            ->with(['destination.category', 'latestPayment', 'ticket'])
            ->latest()
            ->take(5)
            ->get();

        $activeTickets = Ticket::query()
            ->with(['booking.destination'])
            ->whereHas('booking', fn ($q) => $q->where('user_id', $user->id)->where('status', Booking::STATUS_PAID))
            ->where('status', Ticket::STATUS_ACTIVE)
            ->orderBy('visit_date')
            ->take(4)
            ->get();

        return view('pelanggan.dashboard', compact(
            'user',
            'totalBookings',
            'awaitingCount',
            'activeTicketsCount',
            'totalSpent',
            'recentBookings',
            'activeTickets'
        ));
    }
}
