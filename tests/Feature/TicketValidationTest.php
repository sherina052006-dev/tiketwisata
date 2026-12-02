<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Destination;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\TicketValidation;
use App\Models\User;
use App\Services\TicketService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketValidationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_petugas_can_validate_active_ticket_for_today(): void
    {
        $petugas = User::where('email', 'petugas@wisatakita.id')->first();
        $pelanggan = User::where('email', 'pelanggan@wisatakita.id')->first();
        $destination = Destination::first();

        $booking = Booking::create([
            'booking_code' => 'WK-VAL-001',
            'user_id' => $pelanggan->id,
            'destination_id' => $destination->id,
            'visit_date' => now()->toDateString(),
            'quantity' => 2,
            'unit_price' => $destination->ticket_price,
            'total_amount' => $destination->ticket_price * 2,
            'visitor_name' => $pelanggan->name,
            'visitor_email' => $pelanggan->email,
            'visitor_phone' => '081234567890',
            'status' => Booking::STATUS_PAID,
        ]);

        $ticket = Ticket::create([
            'booking_id' => $booking->id,
            'ticket_code' => 'TKT-TEST-001',
            'validation_token' => bin2hex(random_bytes(32)),
            'visit_date' => now()->toDateString(),
            'quantity' => 2,
            'status' => Ticket::STATUS_ACTIVE,
            'issued_at' => now(),
        ]);

        $ticketService = app(TicketService::class);
        $result = $ticketService->validateCode($ticket->qrPayload(), $petugas, true);

        $this->assertTrue($result['valid']);
        $this->assertEquals(TicketValidation::RESULT_VALID, $result['result']);

        $ticket->refresh();
        $this->assertEquals(Ticket::STATUS_USED, $ticket->status);
        $this->assertNotNull($ticket->validated_at);

        // Coba gunakan tiket yang sama untuk kedua kalinya -> harus ditolak
        $duplicateAttempt = $ticketService->validateCode($ticket->ticket_code, $petugas, true);
        $this->assertFalse($duplicateAttempt['valid']);
        $this->assertEquals(TicketValidation::RESULT_ALREADY_USED, $duplicateAttempt['result']);
    }

    public function test_ticket_validation_fails_for_wrong_visit_date(): void
    {
        $petugas = User::where('email', 'petugas@wisatakita.id')->first();
        $pelanggan = User::where('email', 'pelanggan@wisatakita.id')->first();
        $destination = Destination::first();

        $booking = Booking::create([
            'booking_code' => 'WK-VAL-002',
            'user_id' => $pelanggan->id,
            'destination_id' => $destination->id,
            'visit_date' => now()->addDays(2)->toDateString(),
            'quantity' => 1,
            'unit_price' => $destination->ticket_price,
            'total_amount' => $destination->ticket_price,
            'visitor_name' => $pelanggan->name,
            'visitor_email' => $pelanggan->email,
            'visitor_phone' => '081234567890',
            'status' => Booking::STATUS_PAID,
        ]);

        $ticket = Ticket::create([
            'booking_id' => $booking->id,
            'ticket_code' => 'TKT-TEST-002',
            'validation_token' => bin2hex(random_bytes(32)),
            'visit_date' => now()->addDays(2)->toDateString(),
            'quantity' => 1,
            'status' => Ticket::STATUS_ACTIVE,
            'issued_at' => now(),
        ]);

        $ticketService = app(TicketService::class);
        $result = $ticketService->validateCode($ticket->ticket_code, $petugas, true);

        $this->assertFalse($result['valid']);
        $this->assertEquals(TicketValidation::RESULT_WRONG_DATE, $result['result']);
        $this->assertStringContainsString('belum dapat digunakan', $result['message']);
    }

    public function test_past_ticket_is_rejected_as_expired_when_scanned(): void
    {
        $petugas = User::where('email', 'petugas@wisatakita.id')->first();
        $pelanggan = User::where('email', 'pelanggan@wisatakita.id')->first();
        $destination = Destination::first();

        $booking = Booking::create([
            'booking_code' => 'WK-VAL-003',
            'user_id' => $pelanggan->id,
            'destination_id' => $destination->id,
            'visit_date' => now()->subDays(2)->toDateString(),
            'quantity' => 1,
            'unit_price' => $destination->ticket_price,
            'total_amount' => $destination->ticket_price,
            'visitor_name' => $pelanggan->name,
            'visitor_email' => $pelanggan->email,
            'visitor_phone' => '081234567890',
            'status' => Booking::STATUS_PAID,
        ]);

        $ticket = Ticket::create([
            'booking_id' => $booking->id,
            'ticket_code' => 'TKT-TEST-003',
            'validation_token' => bin2hex(random_bytes(32)),
            'visit_date' => now()->subDays(2)->toDateString(),
            'quantity' => 1,
            'status' => Ticket::STATUS_ACTIVE,
            'issued_at' => now()->subDays(3),
        ]);

        $this->assertTrue($ticket->isExpired());
        $this->assertEquals('Kedaluwarsa / Hangus', $ticket->statusLabel());

        $ticketService = app(TicketService::class);
        $result = $ticketService->validateCode($ticket->ticket_code, $petugas, true);

        $this->assertFalse($result['valid']);
        $this->assertEquals(TicketValidation::RESULT_EXPIRED, $result['result']);
        $this->assertStringContainsString('KEDALUWARSA / HANGUS', $result['message']);
    }

    public function test_artisan_command_expires_past_tickets_and_bookings(): void
    {
        $pelanggan = User::where('email', 'pelanggan@wisatakita.id')->first();
        $destination = Destination::first();

        $booking = Booking::create([
            'booking_code' => 'WK-VAL-004',
            'user_id' => $pelanggan->id,
            'destination_id' => $destination->id,
            'visit_date' => now()->subDay()->toDateString(),
            'quantity' => 1,
            'unit_price' => $destination->ticket_price,
            'total_amount' => $destination->ticket_price,
            'visitor_name' => $pelanggan->name,
            'visitor_email' => $pelanggan->email,
            'visitor_phone' => '081234567890',
            'status' => Booking::STATUS_PAID,
        ]);

        $ticket = Ticket::create([
            'booking_id' => $booking->id,
            'ticket_code' => 'TKT-TEST-004',
            'validation_token' => bin2hex(random_bytes(32)),
            'visit_date' => now()->subDay()->toDateString(),
            'quantity' => 1,
            'status' => Ticket::STATUS_ACTIVE,
            'issued_at' => now()->subDays(2),
        ]);

        $this->artisan('tickets:expire')
            ->expectsOutputToContain('Berhasil mengubah 1 tiket menjadi kedaluwarsa')
            ->assertExitCode(0);

        $ticket->refresh();
        $booking->refresh();

        $this->assertEquals(Ticket::STATUS_EXPIRED, $ticket->status);
        $this->assertEquals(Booking::STATUS_EXPIRED, $booking->status);
    }

    public function test_pelanggan_ticket_and_petugas_validation_views_do_not_show_qr_scanner_or_barcode(): void
    {
        $petugas = User::where('email', 'petugas@wisatakita.id')->first();
        $pelanggan = User::where('email', 'pelanggan@wisatakita.id')->first();
        $destination = Destination::first();

        $booking = Booking::create([
            'booking_code' => 'WK-VAL-005',
            'user_id' => $pelanggan->id,
            'destination_id' => $destination->id,
            'visit_date' => now()->toDateString(),
            'quantity' => 1,
            'unit_price' => $destination->ticket_price,
            'total_amount' => $destination->ticket_price,
            'visitor_name' => $pelanggan->name,
            'visitor_email' => $pelanggan->email,
            'visitor_phone' => '081234567890',
            'status' => Booking::STATUS_PAID,
        ]);

        $ticket = Ticket::create([
            'booking_id' => $booking->id,
            'ticket_code' => 'TKT-TEST-005',
            'validation_token' => bin2hex(random_bytes(32)),
            'visit_date' => now()->toDateString(),
            'quantity' => 1,
            'status' => Ticket::STATUS_ACTIVE,
            'issued_at' => now(),
        ]);

        $ticketPage = $this->actingAs($pelanggan)->get(route('pelanggan.bookings.ticket', $booking->booking_code));
        $ticketPage->assertStatus(200);
        $ticketPage->assertSee($ticket->ticket_code);
        $ticketPage->assertDontSee('QR Code');

        $petugasPage = $this->actingAs($petugas)->get(route('petugas.scanner'));
        $petugasPage->assertStatus(200);
        $petugasPage->assertSee('Validasi Kode Tiket');
        $petugasPage->assertDontSee('Scanner Kamera QR Code');
        $petugasPage->assertDontSee('qr-reader');
    }
}
