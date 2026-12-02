<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function __construct(private readonly TicketService $ticketService)
    {
    }

    public function submitProof(Booking $booking, array $data, UploadedFile $proofFile): Payment
    {
        return DB::transaction(function () use ($booking, $data, $proofFile) {
            /** @var Booking $lockedBooking */
            $lockedBooking = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if (! $lockedBooking->canUploadProof()) {
                throw ValidationException::withMessages([
                    'proof' => 'Bukti pembayaran tidak dapat diunggah untuk status pemesanan saat ini.',
                ]);
            }

            $bankAccounts = Setting::activeBankAccounts();
            $selectedIndex = (int) ($data['bank_account_index'] ?? 0);
            $selectedBank = $bankAccounts[$selectedIndex] ?? $bankAccounts[0] ?? null;

            if (! $selectedBank) {
                throw ValidationException::withMessages([
                    'bank_account_index' => 'Rekening tujuan pembayaran belum tersedia.',
                ]);
            }

            $extension = strtolower($proofFile->getClientOriginalExtension() ?: $proofFile->guessExtension() ?: 'jpg');
            $filename = Str::uuid()->toString().'.'.$extension;
            $directory = 'payment-proofs/'.now()->format('Y-m');
            $storedPath = $proofFile->storeAs($directory, $filename, 'local');

            $latest = $lockedBooking->payments()->latest('id')->first();

            if ($latest && $latest->status === Payment::STATUS_PENDING_PAYMENT) {
                $latest->update([
                    'bank_name' => $selectedBank['bank_name'],
                    'account_number' => $selectedBank['account_number'],
                    'account_holder' => $selectedBank['account_holder'],
                    'sender_name' => $data['sender_name'],
                    'sender_bank' => $data['sender_bank'],
                    'proof_path' => $storedPath,
                    'status' => Payment::STATUS_PENDING_VERIFICATION,
                    'rejection_reason' => null,
                    'uploaded_at' => now(),
                ]);
                $payment = $latest->fresh();
            } else {
                $payment = Payment::create([
                    'booking_id' => $lockedBooking->id,
                    'payment_code' => $this->generateUniquePaymentCode(),
                    'bank_name' => $selectedBank['bank_name'],
                    'account_number' => $selectedBank['account_number'],
                    'account_holder' => $selectedBank['account_holder'],
                    'sender_name' => $data['sender_name'],
                    'sender_bank' => $data['sender_bank'],
                    'amount' => $lockedBooking->total_amount,
                    'proof_path' => $storedPath,
                    'status' => Payment::STATUS_PENDING_VERIFICATION,
                    'uploaded_at' => now(),
                ]);
            }

            $lockedBooking->update([
                'status' => Booking::STATUS_AWAITING_VERIFICATION,
            ]);

            return $payment;
        });
    }

    public function approve(Payment $payment, User $admin): Payment
    {
        return DB::transaction(function () use ($payment, $admin) {
            /** @var Payment $lockedPayment */
            $lockedPayment = Payment::query()
                ->with('booking')
                ->whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPayment->status !== Payment::STATUS_PENDING_VERIFICATION) {
                throw ValidationException::withMessages([
                    'payment' => 'Hanya pembayaran yang menunggu verifikasi yang dapat disetujui.',
                ]);
            }

            $lockedPayment->update([
                'status' => Payment::STATUS_APPROVED,
                'rejection_reason' => null,
                'verified_at' => now(),
                'verified_by' => $admin->id,
            ]);

            $lockedPayment->booking->update([
                'status' => Booking::STATUS_PAID,
            ]);

            $this->ticketService->issueForBooking($lockedPayment->booking);

            return $lockedPayment->fresh(['booking.ticket']);
        });
    }

    public function reject(Payment $payment, User $admin, string $reason): Payment
    {
        return DB::transaction(function () use ($payment, $admin, $reason) {
            /** @var Payment $lockedPayment */
            $lockedPayment = Payment::query()
                ->with('booking')
                ->whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPayment->status !== Payment::STATUS_PENDING_VERIFICATION) {
                throw ValidationException::withMessages([
                    'payment' => 'Hanya pembayaran yang menunggu verifikasi yang dapat ditolak.',
                ]);
            }

            $lockedPayment->update([
                'status' => Payment::STATUS_REJECTED,
                'rejection_reason' => $reason,
                'verified_at' => now(),
                'verified_by' => $admin->id,
            ]);

            $lockedPayment->booking->update([
                'status' => Booking::STATUS_REJECTED,
            ]);

            return $lockedPayment->fresh(['booking']);
        });
    }

    private function generateUniquePaymentCode(): string
    {
        do {
            $code = 'PAY-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Payment::query()->where('payment_code', $code)->exists());

        return $code;
    }
}
