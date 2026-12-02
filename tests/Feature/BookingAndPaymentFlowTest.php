<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Destination;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookingAndPaymentFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('local');
    }

    public function test_full_booking_payment_and_verification_flow(): void
    {
        $pelanggan = User::where('email', 'pelanggan@wisatakita.id')->first();
        $admin = User::where('email', 'admin@wisatakita.id')->first();
        $destination = Destination::first();

        // 1. Pelanggan memesan tiket
        $response = $this->actingAs($pelanggan)->post(route('pelanggan.bookings.store', $destination->slug), [
            'visit_date' => now()->addDays(3)->toDateString(),
            'quantity' => 2,
            'visitor_name' => 'Rina Kartika',
            'visitor_email' => 'pelanggan@wisatakita.id',
            'visitor_phone' => '081566777888',
            'notes' => 'Liburan keluarga',
        ]);

        $booking = Booking::where('visitor_name', 'Rina Kartika')->latest()->first();
        $this->assertNotNull($booking);
        $response->assertRedirect(route('pelanggan.bookings.payment', $booking->booking_code));

        // Verifikasi perhitungan server-side
        $this->assertEquals($destination->ticket_price * 2, $booking->total_amount);
        $this->assertEquals(Booking::STATUS_PENDING_PAYMENT, $booking->status);

        // 2. Pelanggan mengunggah bukti pembayaran manual
        $fakeProof = UploadedFile::fake()->image('bukti_transfer.jpg', 600, 800);
        $uploadResponse = $this->actingAs($pelanggan)->post(route('pelanggan.bookings.upload-proof', $booking->booking_code), [
            'bank_account_index' => 0,
            'sender_name' => 'Rina Kartika',
            'sender_bank' => 'BCA',
            'proof' => $fakeProof,
        ]);

        $uploadResponse->assertRedirect(route('pelanggan.bookings.show', $booking->booking_code));
        $booking->refresh();
        $this->assertEquals(Booking::STATUS_AWAITING_VERIFICATION, $booking->status);

        $payment = $booking->latestPayment;
        $this->assertNotNull($payment);
        $this->assertEquals(Payment::STATUS_PENDING_VERIFICATION, $payment->status);
        $this->assertTrue(Storage::disk('local')->exists($payment->proof_path));

        // 3. Admin memverifikasi dan menyetujui pembayaran
        $approveResponse = $this->actingAs($admin)->post(route('admin.payments.approve', $payment));
        $approveResponse->assertRedirect(route('admin.payments.show', $payment));

        $booking->refresh();
        $payment->refresh();
        $this->assertEquals(Booking::STATUS_PAID, $booking->status);
        $this->assertEquals(Payment::STATUS_APPROVED, $payment->status);

        // 4. Pastikan e-tiket digital otomatis dibuat dengan kode unik
        $ticket = $booking->ticket;
        $this->assertNotNull($ticket);
        $this->assertEquals(Ticket::STATUS_ACTIVE, $ticket->status);
        $this->assertEquals(2, $ticket->quantity);

        // 5. Pelanggan dapat mengunduh PDF tiket
        $pdfResponse = $this->actingAs($pelanggan)->get(route('pelanggan.bookings.ticket.pdf', $booking->booking_code));
        $pdfResponse->assertStatus(200);
        $this->assertEquals('application/pdf', $pdfResponse->headers->get('content-type'));
    }

    public function test_admin_can_reject_payment_with_reason(): void
    {
        $pelanggan = User::where('email', 'pelanggan@wisatakita.id')->first();
        $admin = User::where('email', 'admin@wisatakita.id')->first();
        $destination = Destination::first();

        $storeResponse = $this->actingAs($pelanggan)->post(route('pelanggan.bookings.store', $destination->slug), [
            'visit_date' => now()->addDays(5)->toDateString(),
            'quantity' => 1,
            'visitor_name' => 'Rina Kartika',
            'visitor_email' => 'pelanggan@wisatakita.id',
            'visitor_phone' => '081566777888',
        ]);
        $storeResponse->assertSessionHasNoErrors();

        $booking = Booking::where('visitor_name', 'Rina Kartika')->latest('id')->firstOrFail();
        $fakeProof = UploadedFile::fake()->image('bukti_salah.jpg');

        $uploadResponse = $this->actingAs($pelanggan)->post(route('pelanggan.bookings.upload-proof', $booking->booking_code), [
            'bank_account_index' => 0,
            'sender_name' => 'Rina Kartika',
            'sender_bank' => 'BCA',
            'proof' => $fakeProof,
        ]);
        $uploadResponse->assertSessionHasNoErrors();

        $payment = $booking->fresh()->latestPayment;

        $rejectResponse = $this->actingAs($admin)->post(route('admin.payments.reject', $payment), [
            'rejection_reason' => 'Nominal transfer tidak sesuai dengan tagihan.',
        ]);

        $rejectResponse->assertRedirect(route('admin.payments.show', $payment));

        $payment->refresh();
        $booking->refresh();
        $this->assertEquals(Payment::STATUS_REJECTED, $payment->status);
        $this->assertEquals(Booking::STATUS_REJECTED, $booking->status);
        $this->assertEquals('Nominal transfer tidak sesuai dengan tagihan.', $payment->rejection_reason);
    }
}
