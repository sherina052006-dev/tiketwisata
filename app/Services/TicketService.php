<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Ticket;
use App\Models\TicketValidation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TicketService
{
    public function issueForBooking(Booking $booking): Ticket
    {
        $existing = $booking->ticket()->first();
        if ($existing) {
            return $existing;
        }

        return Ticket::create([
            'booking_id' => $booking->id,
            'ticket_code' => $this->generateUniqueTicketCode(),
            'validation_token' => bin2hex(random_bytes(32)),
            'visit_date' => $booking->visit_date,
            'quantity' => $booking->quantity,
            'status' => Ticket::STATUS_ACTIVE,
            'issued_at' => now(),
        ]);
    }

    /**
     * Validate a scanned QR payload or manual ticket code.
     *
     * @return array{valid: bool, result: string, message: string, ticket: ?Ticket}
     */
    public function validateCode(string $rawInput, User $petugas, bool $markAsUsed = true): array
    {
        $trimmed = trim($rawInput);

        return DB::transaction(function () use ($trimmed, $petugas, $markAsUsed) {
            $parsedCode = $trimmed;
            $providedSig = null;

            if (str_starts_with($trimmed, 'WK1|')) {
                $parts = explode('|', $trimmed, 3);
                if (count($parts) !== 3 || empty($parts[1]) || empty($parts[2])) {
                    $this->logValidation(null, $trimmed, $petugas, TicketValidation::RESULT_INVALID_CODE, 'Format QR Code tidak valid.');

                    return [
                        'valid' => false,
                        'result' => TicketValidation::RESULT_INVALID_CODE,
                        'message' => 'Format QR Code tidak dikenali oleh sistem.',
                        'ticket' => null,
                    ];
                }
                $parsedCode = strtoupper(trim($parts[1]));
                $providedSig = trim($parts[2]);
            } else {
                $parsedCode = strtoupper($trimmed);
            }

            /** @var Ticket|null $ticket */
            $ticket = Ticket::query()
                ->with(['booking.destination', 'booking.user', 'validator'])
                ->where('ticket_code', $parsedCode)
                ->lockForUpdate()
                ->first();

            if (! $ticket) {
                $this->logValidation(null, $trimmed, $petugas, TicketValidation::RESULT_INVALID_CODE, 'Kode tiket tidak ditemukan.');

                return [
                    'valid' => false,
                    'result' => TicketValidation::RESULT_INVALID_CODE,
                    'message' => 'Kode tiket tidak ditemukan di sistem.',
                    'ticket' => null,
                ];
            }

            if ($providedSig !== null && ! hash_equals($ticket->signature(), $providedSig)) {
                $this->logValidation($ticket, $trimmed, $petugas, TicketValidation::RESULT_INVALID_CODE, 'Tanda tangan QR Code tidak cocok.');

                return [
                    'valid' => false,
                    'result' => TicketValidation::RESULT_INVALID_CODE,
                    'message' => 'QR Code tidak valid atau telah dimodifikasi.',
                    'ticket' => null,
                ];
            }

            $booking = $ticket->booking;

            if ($ticket->status === Ticket::STATUS_CANCELLED || $booking->status === Booking::STATUS_CANCELLED) {
                $this->logValidation($ticket, $trimmed, $petugas, TicketValidation::RESULT_CANCELLED, 'Tiket sudah dibatalkan.');

                return [
                    'valid' => false,
                    'result' => TicketValidation::RESULT_CANCELLED,
                    'message' => 'Tiket ini telah dibatalkan dan tidak berlaku.',
                    'ticket' => $ticket,
                ];
            }

            if (! in_array($booking->status, [Booking::STATUS_PAID, Booking::STATUS_COMPLETED], true)) {
                $this->logValidation($ticket, $trimmed, $petugas, TicketValidation::RESULT_NOT_PAID, 'Pembayaran belum lunas.');

                return [
                    'valid' => false,
                    'result' => TicketValidation::RESULT_NOT_PAID,
                    'message' => 'Tiket belum lunas atau pembayaran belum diverifikasi admin.',
                    'ticket' => $ticket,
                ];
            }

            if ($ticket->status === Ticket::STATUS_USED) {
                $usedAt = $ticket->validated_at?->translatedFormat('d M Y H:i') ?? '-';
                $this->logValidation($ticket, $trimmed, $petugas, TicketValidation::RESULT_ALREADY_USED, "Tiket sudah digunakan pada {$usedAt}.");

                return [
                    'valid' => false,
                    'result' => TicketValidation::RESULT_ALREADY_USED,
                    'message' => "Tiket sudah pernah digunakan pada {$usedAt}. Tidak dapat digunakan ulang.",
                    'ticket' => $ticket,
                ];
            }

            if ($ticket->isExpired()) {
                $expectedDate = $ticket->visit_date->translatedFormat('d F Y');
                $this->logValidation($ticket, $trimmed, $petugas, TicketValidation::RESULT_EXPIRED, "Tiket kedaluwarsa. Tanggal kunjungan {$expectedDate} telah terlewat.");

                return [
                    'valid' => false,
                    'result' => TicketValidation::RESULT_EXPIRED,
                    'message' => "Tiket telah KEDALUWARSA / HANGUS karena tanggal kunjungan ({$expectedDate}) telah terlewat.",
                    'ticket' => $ticket,
                ];
            }

            if ($ticket->visit_date->isFuture() && ! $ticket->visit_date->isToday()) {
                $expectedDate = $ticket->visit_date->translatedFormat('d F Y');
                $today = now()->translatedFormat('d F Y');
                $this->logValidation($ticket, $trimmed, $petugas, TicketValidation::RESULT_WRONG_DATE, "Belum tanggal kunjungan. Tanggal kunjungan tiket {$expectedDate}, hari ini {$today}.");

                return [
                    'valid' => false,
                    'result' => TicketValidation::RESULT_WRONG_DATE,
                    'message' => "Tiket belum dapat digunakan. Tanggal kunjungan tiket ini adalah {$expectedDate} (hari ini {$today}).",
                    'ticket' => $ticket,
                ];
            }

            if ($markAsUsed) {
                $ticket->update([
                    'status' => Ticket::STATUS_USED,
                    'validated_at' => now(),
                    'validated_by' => $petugas->id,
                ]);

                $booking->update([
                    'status' => Booking::STATUS_COMPLETED,
                ]);

                $this->logValidation($ticket, $trimmed, $petugas, TicketValidation::RESULT_VALID, 'Tiket berhasil divalidasi dan ditandai sudah digunakan.');
            }

            return [
                'valid' => true,
                'result' => TicketValidation::RESULT_VALID,
                'message' => $markAsUsed
                    ? 'Tiket VALID! Pengunjung diperbolehkan masuk.'
                    : 'Tiket VALID dan siap digunakan hari ini.',
                'ticket' => $ticket->fresh(['booking.destination', 'booking.user', 'validator']),
            ];
        });
    }

    private function logValidation(?Ticket $ticket, string $scannedCode, User $petugas, string $result, string $notes): void
    {
        TicketValidation::create([
            'ticket_id' => $ticket?->id,
            'scanned_code' => Str::limit($scannedCode, 120, ''),
            'petugas_id' => $petugas->id,
            'result' => $result,
            'notes' => $notes,
            'validated_at' => now(),
        ]);
    }

    /**
     * Mark past active tickets and bookings as expired.
     */
    public function expireOverdueTickets(): int
    {
        $today = now()->toDateString();

        return DB::transaction(function () use ($today) {
            $overdueTickets = Ticket::query()
                ->where('status', Ticket::STATUS_ACTIVE)
                ->where('visit_date', '<', $today)
                ->get();

            $count = 0;
            foreach ($overdueTickets as $ticket) {
                $ticket->update([
                    'status' => Ticket::STATUS_EXPIRED,
                ]);

                if ($ticket->booking && $ticket->booking->status === Booking::STATUS_PAID) {
                    $ticket->booking->update([
                        'status' => Booking::STATUS_EXPIRED,
                    ]);
                }

                $count++;
            }

            return $count;
        });
    }

    private function generateUniqueTicketCode(): string
    {
        do {
            $code = 'TKT-WK-'.Str::upper(Str::random(8));
        } while (Ticket::query()->where('ticket_code', $code)->exists());

        return $code;
    }
}
