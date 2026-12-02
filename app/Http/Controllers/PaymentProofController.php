<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentProofController extends Controller
{
    public function show(Request $request, Payment $payment): StreamedResponse
    {
        $user = $request->user();
        $payment->loadMissing('booking');

        $isAuthorized = $user->hasRole('admin')
            || ($user->hasRole('pelanggan') && (int) $payment->booking->user_id === (int) $user->id);

        if (! $isAuthorized) {
            abort(403, 'Anda tidak memiliki akses untuk melihat bukti pembayaran ini.');
        }

        if (! $payment->proof_path || ! Storage::disk('local')->exists($payment->proof_path)) {
            abort(404, 'File bukti pembayaran tidak ditemukan.');
        }

        return Storage::disk('local')->response($payment->proof_path);
    }
}
