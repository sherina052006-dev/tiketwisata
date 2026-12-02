<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Destination;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function createBooking(User $user, Destination $destination, array $data): Booking
    {
        return DB::transaction(function () use ($user, $destination, $data) {
            /** @var Destination $lockedDestination */
            $lockedDestination = Destination::query()
                ->whereKey($destination->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedDestination->is_active) {
                throw ValidationException::withMessages([
                    'destination' => 'Destinasi wisata sedang tidak aktif untuk pemesanan.',
                ]);
            }

            if ($lockedDestination->ticket_price <= 0) {
                throw ValidationException::withMessages([
                    'destination' => 'Harga tiket destinasi belum valid.',
                ]);
            }

            $visitDate = (string) $data['visit_date'];
            $quantity = (int) $data['quantity'];

            if ($quantity < 1) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah tiket minimal 1.',
                ]);
            }

            $remainingQuota = $lockedDestination->remainingQuotaForDate($visitDate);
            if ($quantity > $remainingQuota) {
                throw ValidationException::withMessages([
                    'quantity' => "Kuota tiket pada tanggal tersebut tersisa {$remainingQuota} tiket.",
                ]);
            }

            // Always calculate prices server-side to prevent browser tampering.
            $unitPrice = (int) $lockedDestination->ticket_price;
            $totalAmount = $unitPrice * $quantity;

            $booking = Booking::create([
                'booking_code' => $this->generateUniqueBookingCode(),
                'user_id' => $user->id,
                'destination_id' => $lockedDestination->id,
                'visit_date' => $visitDate,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_amount' => $totalAmount,
                'visitor_name' => $data['visitor_name'],
                'visitor_email' => $data['visitor_email'],
                'visitor_phone' => $data['visitor_phone'],
                'notes' => $data['notes'] ?? null,
                'status' => Booking::STATUS_PENDING_PAYMENT,
            ]);

            $bankAccounts = Setting::activeBankAccounts();
            $defaultBank = $bankAccounts[0] ?? [
                'bank_name' => 'Bank BCA',
                'account_number' => '8470123456',
                'account_holder' => 'PT WisataKita Nusantara',
            ];

            Payment::create([
                'booking_id' => $booking->id,
                'payment_code' => $this->generateUniquePaymentCode(),
                'bank_name' => $defaultBank['bank_name'],
                'account_number' => $defaultBank['account_number'],
                'account_holder' => $defaultBank['account_holder'],
                'amount' => $totalAmount,
                'status' => Payment::STATUS_PENDING_PAYMENT,
            ]);

            return $booking->load(['destination', 'latestPayment']);
        });
    }

    public function cancelBooking(Booking $booking): Booking
    {
        return DB::transaction(function () use ($booking) {
            /** @var Booking $locked */
            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if (! $locked->canCancel()) {
                throw ValidationException::withMessages([
                    'booking' => 'Pemesanan tidak dapat dibatalkan pada status saat ini.',
                ]);
            }

            $locked->update([
                'status' => Booking::STATUS_CANCELLED,
                'cancelled_at' => now(),
            ]);

            return $locked->fresh();
        });
    }

    private function generateUniqueBookingCode(): string
    {
        do {
            $code = 'WK-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Booking::query()->where('booking_code', $code)->exists());

        return $code;
    }

    private function generateUniquePaymentCode(): string
    {
        do {
            $code = 'PAY-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Payment::query()->where('payment_code', $code)->exists());

        return $code;
    }
}
