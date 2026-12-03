<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $totalDestinations = Destination::query()
            ->where('manager_id', $user->id)
            ->count();

        $activeDestinations = Destination::query()
            ->where('manager_id', $user->id)
            ->active()
            ->count();

        $bookingsQuery = Booking::query()
            ->whereHas('destination', fn ($q) => $q->where('manager_id', $user->id));

        $totalBookings = (clone $bookingsQuery)->count();
        $totalRevenue = (int) (clone $bookingsQuery)
            ->whereIn('status', [Booking::STATUS_PAID, Booking::STATUS_COMPLETED])
            ->sum('total_amount');

        $myDestinations = Destination::query()
            ->with(['category', 'province'])
            ->where('manager_id', $user->id)
            ->withCount('bookings')
            ->latest()
            ->take(5)
            ->get();

        $recentBookings = (clone $bookingsQuery)
            ->with(['destination.province', 'user'])
            ->latest()
            ->take(6)
            ->get();

        return view('pengelola.dashboard', compact(
            'user',
            'totalDestinations',
            'activeDestinations',
            'totalBookings',
            'totalRevenue',
            'myDestinations',
            'recentBookings'
        ));
    }
}
