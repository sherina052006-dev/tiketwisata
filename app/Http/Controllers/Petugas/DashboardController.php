<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Ticket;
use App\Models\TicketValidation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $today = now()->toDateString();

        $pendingTodayCount = Ticket::query()
            ->whereDate('visit_date', $today)
            ->where('status', Ticket::STATUS_ACTIVE)
            ->whereHas('booking', fn ($q) => $q->where('status', Booking::STATUS_PAID))
            ->count();

        $validatedTodayCount = Ticket::query()
            ->whereDate('validated_at', $today)
            ->where('status', Ticket::STATUS_USED)
            ->count();

        $totalValidatedByMe = TicketValidation::query()
            ->where('petugas_id', $request->user()->id)
            ->where('result', TicketValidation::RESULT_VALID)
            ->count();

        $todayTickets = Ticket::query()
            ->with(['booking.destination', 'booking.user'])
            ->whereDate('visit_date', $today)
            ->where('status', Ticket::STATUS_ACTIVE)
            ->whereHas('booking', fn ($q) => $q->where('status', Booking::STATUS_PAID))
            ->latest('issued_at')
            ->take(10)
            ->get();

        $recentValidations = TicketValidation::query()
            ->with(['ticket.booking.destination', 'petugas'])
            ->latest('validated_at')
            ->take(10)
            ->get();

        return view('petugas.dashboard', compact(
            'pendingTodayCount',
            'validatedTodayCount',
            'totalValidatedByMe',
            'todayTickets',
            'recentValidations'
        ));
    }
}
