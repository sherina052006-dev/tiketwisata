<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $status = trim((string) $request->string('status'));

        $bookings = Booking::query()
            ->with(['destination.province', 'user', 'latestPayment'])
            ->whereHas('destination', fn ($q) => $q->where('manager_id', $request->user()->id))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('pengelola.bookings.index', compact('bookings', 'status'));
    }

    public function show(Request $request, Booking $booking): View
    {
        $booking->load(['destination.province', 'user', 'latestPayment', 'ticket']);

        if ((int) $booking->destination?->manager_id !== (int) $request->user()->id) {
            abort(403);
        }

        return view('pengelola.bookings.show', compact('booking'));
    }
}
