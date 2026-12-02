@extends('layouts.dashboard')

@section('title', 'Detail Pemesanan ' . $booking->booking_code)
@section('page_title', 'Detail Pemesanan')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('pelanggan.bookings.index') }}" class="text-sm font-semibold text-slate-600 hover:text-teal-700">&larr; Kembali ke Riwayat Pemesanan</a>
    <div class="flex flex-wrap gap-2">
        @if ($booking->canUploadProof())
            <a href="{{ route('pelanggan.bookings.payment', $booking->booking_code) }}" class="rounded-xl bg-amber-500 hover:bg-amber-600 px-4 py-2 text-sm font-bold text-white">
                {{ $booking->status === 'rejected' ? 'Unggah Ulang Bukti Bayar' : 'Lanjut Pembayaran' }}
            </a>
        @endif
        @if ($booking->canDownloadTicket())
            <a href="{{ route('pelanggan.bookings.ticket', $booking->booking_code) }}" class="rounded-xl bg-teal-600 hover:bg-teal-700 px-4 py-2 text-sm font-bold text-white">Lihat Tiket Digital</a>
            <a href="{{ route('pelanggan.bookings.ticket.pdf', $booking->booking_code) }}" class="rounded-xl bg-emerald-600 hover:bg-emerald-700 px-4 py-2 text-sm font-bold text-white">Unduh PDF</a>
        @endif
        @if ($booking->canCancel())
            <form action="{{ route('pelanggan.bookings.cancel', $booking->booking_code) }}" method="POST" onsubmit="return confirm('Batalkan pemesanan ini?')">
                @csrf
                <button type="submit" class="rounded-xl border border-rose-300 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100 cursor-pointer">Batalkan Pesanan</button>
            </form>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100">
                <div>
                    <p class="text-xs text-slate-500">Kode Pemesanan</p>
                    <p class="font-mono text-lg font-extrabold text-slate-900">{{ $booking->booking_code }}</p>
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
                    <dt class="text-xs text-slate-500">Lokasi</dt>
                    <dd class="text-slate-700 mt-0.5">{{ $booking->destination->location }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Tanggal Kunjungan</dt>
                    <dd class="font-bold text-slate-900 mt-0.5">{{ $booking->visit_date->translatedFormat('d F Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Jumlah Tiket</dt>
                    <dd class="font-bold text-slate-900 mt-0.5">{{ $booking->quantity }} Orang (&times; {{ $booking->formatted_unit_price }})</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Nama Pengunjung</dt>
                    <dd class="font-semibold text-slate-800 mt-0.5">{{ $booking->visitor_name }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Kontak Pengunjung</dt>
                    <dd class="text-slate-700 mt-0.5">{{ $booking->visitor_phone }} &bull; {{ $booking->visitor_email }}</dd>
                </div>
                <div class="sm:col-span-2 pt-3 border-t border-slate-100 flex items-center justify-between">
                    <dt class="font-bold text-slate-900">Total Pembayaran</dt>
                    <dd class="text-xl font-extrabold text-teal-700">{{ $booking->formatted_total }}</dd>
                </div>
            </dl>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <h3 class="text-base font-bold text-slate-900 mb-4">Riwayat Pembayaran Manual</h3>
            @if ($booking->payments->isEmpty())
                <p class="text-sm text-slate-500">Belum ada data pembayaran.</p>
            @else
                <div class="space-y-4">
                    @foreach ($booking->payments as $payment)
                        <div class="rounded-2xl border border-slate-200 p-4 space-y-2 text-sm">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-mono text-xs font-bold text-slate-800">{{ $payment->payment_code }}</span>
                                <span class="rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $payment->statusBadgeClass() }}">
                                    {{ $payment->statusLabel() }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-600">
                                Tujuan: <strong>{{ $payment->bank_name }}</strong> ({{ $payment->account_number }}) a.n {{ $payment->account_holder }}
                            </p>
                            @if ($payment->sender_name)
                                <p class="text-xs text-slate-600">Pengirim: <strong>{{ $payment->sender_name }}</strong> ({{ $payment->sender_bank }})</p>
                            @endif
                            @if ($payment->rejection_reason)
                                <div class="rounded-xl bg-rose-50 border border-rose-200 p-3 text-xs text-rose-800">
                                    <strong>Alasan Penolakan:</strong> {{ $payment->rejection_reason }}
                                </div>
                            @endif
                            @if ($payment->proof_path)
                                <div class="pt-2">
                                    <a href="{{ route('payments.proof', $payment) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-semibold text-teal-700 hover:underline">
                                        Lihat Bukti Transfer yang Diunggah &rarr;
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="lg:col-span-5">
        @if ($booking->ticket && $booking->canDownloadTicket())
            <div class="bg-white rounded-2xl border border-emerald-200 p-6 shadow-xs text-center">
                <span class="inline-block rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-800">Tiket Digital Terbit</span>
                <p class="mt-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Kode Tiket</p>
                <h3 class="mt-1 font-mono text-xl font-extrabold text-slate-900">{{ $booking->ticket->ticket_code }}</h3>
                <p class="text-xs text-slate-500 mt-1">{{ $booking->ticket->statusLabel() }}</p>
                <div class="mt-5 grid grid-cols-2 gap-3">
                    <a href="{{ route('pelanggan.bookings.ticket', $booking->booking_code) }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-xs font-bold text-slate-800 hover:bg-slate-50">Buka E-Tiket</a>
                    <a href="{{ route('pelanggan.bookings.ticket.pdf', $booking->booking_code) }}" class="rounded-xl bg-teal-600 px-4 py-2.5 text-xs font-bold text-white hover:bg-teal-700">Unduh PDF</a>
                </div>
            </div>
        @else
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                <h3 class="text-base font-bold text-slate-900">Status Tiket Digital</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Tiket digital dan file PDF akan otomatis diterbitkan setelah pembayaran Anda diverifikasi dan disetujui oleh Admin.
                </p>
            </div>
        @endif
    </div>
</div>
@endsection
