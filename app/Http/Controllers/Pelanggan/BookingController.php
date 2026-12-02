<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\StoreBookingRequest;
use App\Http\Requests\Payment\UploadPaymentProofRequest;
use App\Models\Booking;
use App\Models\Destination;
use App\Models\Setting;
use App\Services\BookingService;
use App\Services\PaymentService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(
        private readonly BookingService $bookingService,
        private readonly PaymentService $paymentService,
    ) {
    }

    public function index(Request $request): View
    {
        $status = trim((string) $request->string('status'));
        $search = trim((string) $request->string('q'));

        $query = $request->user()
            ->bookings()
            ->with(['destination.category', 'latestPayment', 'ticket'])
            ->latest();

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhereHas('destination', fn ($dq) => $dq->where('name', 'like', "%{$search}%"));
            });
        }

        $bookings = $query->paginate(10)->withQueryString();

        return view('pelanggan.bookings.index', compact('bookings', 'status', 'search'));
    }

    public function store(StoreBookingRequest $request, Destination $destination): RedirectResponse
    {
        $booking = $this->bookingService->createBooking(
            $request->user(),
            $destination,
            $request->validated()
        );

        return redirect()
            ->route('pelanggan.bookings.payment', $booking)
            ->with('success', "Pemesanan {$booking->booking_code} berhasil dibuat. Silakan selesaikan pembayaran manual.");
    }

    public function show(Booking $booking): View
    {
        Gate::authorize('view', $booking);

        $booking->load(['destination.category', 'payments.verifier', 'ticket.validator']);

        return view('pelanggan.bookings.show', compact('booking'));
    }

    public function payment(Booking $booking): View
    {
        Gate::authorize('pay', $booking);

        $booking->load(['destination', 'latestPayment', 'payments']);
        $bankAccounts = Setting::activeBankAccounts();
        $instructions = Setting::getValue('payment_instructions', '');

        return view('pelanggan.bookings.payment', compact('booking', 'bankAccounts', 'instructions'));
    }

    public function uploadProof(UploadPaymentProofRequest $request, Booking $booking): RedirectResponse
    {
        Gate::authorize('pay', $booking);

        $this->paymentService->submitProof(
            $booking,
            $request->validated(),
            $request->file('proof')
        );

        return redirect()
            ->route('pelanggan.bookings.show', $booking)
            ->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi dari admin.');
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        Gate::authorize('cancel', $booking);

        $this->bookingService->cancelBooking($booking);

        return redirect()
            ->route('pelanggan.bookings.index')
            ->with('success', "Pemesanan {$booking->booking_code} berhasil dibatalkan.");
    }

    public function ticket(Booking $booking): View
    {
        Gate::authorize('downloadTicket', $booking);

        $booking->load(['destination.category', 'user', 'ticket.validator']);
        $ticketTerms = Setting::getValue('ticket_terms', '');

        return view('tickets.show', compact('booking', 'ticketTerms'));
    }

    public function downloadPdf(Booking $booking): Response
    {
        Gate::authorize('downloadTicket', $booking);

        $booking->load(['destination.category', 'user', 'ticket']);
        $ticketTerms = Setting::getValue('ticket_terms', '');
        $siteName = Setting::getValue('site_name', 'WisataKita');

        $pdf = Pdf::loadView('tickets.pdf', compact('booking', 'ticketTerms', 'siteName'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("Tiket-{$booking->booking_code}.pdf");
    }
}
