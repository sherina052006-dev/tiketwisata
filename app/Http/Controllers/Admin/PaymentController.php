<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payment\RejectPaymentRequest;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService)
    {
    }

    public function index(Request $request): View
    {
        $status = trim((string) $request->string('status'));
        $search = trim((string) $request->string('q'));

        $query = Payment::query()
            ->with(['booking.user', 'booking.destination', 'verifier'])
            ->latest();

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('payment_code', 'like', "%{$search}%")
                    ->orWhere('sender_name', 'like', "%{$search}%")
                    ->orWhereHas('booking', fn ($bq) => $bq->where('booking_code', 'like', "%{$search}%"));
            });
        }

        $payments = $query->paginate(12)->withQueryString();

        $counts = [
            'pending_verification' => Payment::query()->where('status', Payment::STATUS_PENDING_VERIFICATION)->count(),
            'approved' => Payment::query()->where('status', Payment::STATUS_APPROVED)->count(),
            'rejected' => Payment::query()->where('status', Payment::STATUS_REJECTED)->count(),
        ];

        return view('admin.payments.index', compact('payments', 'status', 'search', 'counts'));
    }

    public function show(Payment $payment): View
    {
        $payment->load(['booking.user', 'booking.destination', 'booking.ticket', 'verifier']);

        return view('admin.payments.show', compact('payment'));
    }

    public function approve(Request $request, Payment $payment): RedirectResponse
    {
        $this->paymentService->approve($payment, $request->user());

        return redirect()
            ->route('admin.payments.show', $payment)
            ->with('success', "Pembayaran {$payment->payment_code} berhasil disetujui dan tiket digital telah diterbitkan.");
    }

    public function reject(RejectPaymentRequest $request, Payment $payment): RedirectResponse
    {
        $this->paymentService->reject(
            $payment,
            $request->user(),
            $request->string('rejection_reason')->toString()
        );

        return redirect()
            ->route('admin.payments.show', $payment)
            ->with('success', "Pembayaran {$payment->payment_code} ditolak beserta alasan penolakan.");
    }
}
