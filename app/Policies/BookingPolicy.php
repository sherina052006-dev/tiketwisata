<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('pelanggan') && (int) $booking->user_id === (int) $user->id) {
            return true;
        }

        return false;
    }

    public function pay(User $user, Booking $booking): bool
    {
        return $user->hasRole('pelanggan') && (int) $booking->user_id === (int) $user->id;
    }

    public function cancel(User $user, Booking $booking): bool
    {
        return $user->hasRole('pelanggan')
            && (int) $booking->user_id === (int) $user->id
            && $booking->canCancel();
    }

    public function downloadTicket(User $user, Booking $booking): bool
    {
        if ($user->hasRole('admin') && $booking->canDownloadTicket()) {
            return true;
        }

        return $user->hasRole('pelanggan')
            && (int) $booking->user_id === (int) $user->id
            && $booking->canDownloadTicket();
    }
}
