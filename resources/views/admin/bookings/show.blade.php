@extends('layouts.dashboard')

@section('title', 'Detail Pemesanan ' . $booking->booking_code)
@section('page_title', 'Detail Pemesanan (Admin)')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.bookings.index') }}" class="text-sm font-semibold text-slate-600 hover:text-teal-700">&larr; Kembali ke Daftar Pemesanan</a>
        @if ($booking->canCancel())
            <form action="{{ route('admin.bookings.cancel', $booking->booking_code) }}" method="POST" onsubmit="return confirm('Batalkan pemesanan ini secara administratif?')">
                @csrf
                <button type="submit" class="rounded-xl border border-rose-300 bg-rose-50 px-4 py-2 text-xs font-bold text-rose-700 hover:bg-rose-100 cursor-pointer">
                    Batalkan Pemesanan
                </button>
            </form>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div>
                <p class="text-xs text-slate-500">Kode Pemesanan</p>
                <p class="font-mono text-xl font-extrabold text-slate-900">{{ $booking->booking_code }}</p>
            </div>
            <span class="rounded-full border px-3 py-1 text-xs font-bold {{ $booking->statusBadgeClass() }}">
                {{ $booking->statusLabel() }}
            </span>
        </div>

        <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-xs text-slate-500">Destinasi Wisata</dt>
                <dd class="font-bold text-slate-900 mt-0.5">{{ $booking->destination->name }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Tanggal Kunjungan</dt>
                <dd class="font-bold text-slate-900 mt-0.5">{{ $booking->visit_date->translatedFormat('d F Y') }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Jumlah & Harga</dt>
                <dd class="font-semibold text-slate-800 mt-0.5">{{ $booking->quantity }} Orang (&times; {{ $booking->formatted_unit_price }})</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Total Pembayaran</dt>
                <dd class="text-xl font-extrabold text-teal-700 mt-0.5">{{ $booking->formatted_total }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Akun Pemesan</dt>
                <dd class="text-slate-800 font-semibold mt-0.5">{{ $booking->user->name }} ({{ $booking->user->email }})</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Data Pengunjung Fisik</dt>
                <dd class="text-slate-800 mt-0.5">{{ $booking->visitor_name }} &bull; {{ $booking->visitor_phone }}</dd>
            </div>
            @if ($booking->notes)
                <div class="sm:col-span-2">
                    <dt class="text-xs text-slate-500">Catatan Pemesanan</dt>
                    <dd class="text-slate-700 mt-0.5 bg-slate-50 p-3 rounded-xl border border-slate-100">{{ $booking->notes }}</dd>
                </div>
            @endif
        </dl>
    </div>

    <!-- Payments Section -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <h3 class="text-base font-bold text-slate-900 mb-4">Catatan Transaksi Pembayaran</h3>
        <div class="space-y-3">
            @forelse ($booking->payments as $payment)
                <div class="rounded-xl border border-slate-200 p-4 text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-mono font-bold text-slate-900">{{ $payment->payment_code }}</span>
                            <span class="rounded-full border px-2 py-0.5 text-[11px] font-semibold {{ $payment->statusBadgeClass() }}">
                                {{ $payment->statusLabel() }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-600 mt-1">
                            Tujuan: {{ $payment->bank_name }} ({{ $payment->account_number }}) &bull; Pengirim: {{ $payment->sender_name ?? '-' }} ({{ $payment->sender_bank ?? '-' }})
                        </p>
                        @if ($payment->verifier)
                            <p class="text-[11px] text-slate-500 mt-0.5">Diverifikasi oleh {{ $payment->verifier->name }} pada {{ $payment->verified_at?->translatedFormat('d M Y H:i') }}</p>
                        @endif
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        @if ($payment->proof_path)
                            <a href="{{ route('payments.proof', $payment) }}" target="_blank" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Bukti Transfer</a>
                        @endif
                        <a href="{{ route('admin.payments.show', $payment) }}" class="rounded-lg bg-teal-600 hover:bg-teal-700 px-3 py-1.5 text-xs font-bold text-white">Detail</a>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-500">Belum ada pembayaran.</p>
            @endforelse
        </div>
    </div>

    <!-- Ticket Section -->
    @if ($booking->ticket)
        <div class="bg-white rounded-2xl border border-emerald-200 p-6 shadow-xs">
            <h3 class="text-base font-bold text-slate-900 mb-3">Tiket Digital Diterbitkan</h3>
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-sm">
                <div>
                    <p class="font-mono text-base font-extrabold text-teal-800">{{ $booking->ticket->ticket_code }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">Berlaku untuk {{ $booking->ticket->quantity }} orang pada {{ $booking->ticket->visit_date->translatedFormat('d F Y') }}</p>
                    <p class="text-xs text-slate-600 mt-1">Status: <strong>{{ $booking->ticket->statusLabel() }}</strong></p>
                </div>
                <div class="flex gap-2 shrink-0">
                    <a href="{{ route('pelanggan.bookings.ticket', $booking->booking_code) }}" target="_blank" class="rounded-xl border border-slate-300 px-4 py-2 text-xs font-bold text-slate-800 hover:bg-slate-50">Tampilan E-Tiket</a>
                    <a href="{{ route('pelanggan.bookings.ticket.pdf', $booking->booking_code) }}" class="rounded-xl bg-teal-600 px-4 py-2 text-xs font-bold text-white hover:bg-teal-700">Unduh PDF</a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
