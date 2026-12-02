@extends('layouts.dashboard')

@section('title', 'Tiket Digital ' . $booking->ticket->ticket_code)
@section('page_title', 'Tiket Digital Wisata')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <a href="{{ route('pelanggan.bookings.show', $booking->booking_code) }}" class="text-sm font-semibold text-slate-600 hover:text-teal-700">&larr; Kembali ke Detail Pemesanan</a>
        <a href="{{ route('pelanggan.bookings.ticket.pdf', $booking->booking_code) }}" class="inline-flex items-center gap-2 rounded-xl bg-teal-600 hover:bg-teal-700 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
            <span>Unduh Tiket PDF</span>
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-md">
        <div class="bg-gradient-to-r from-teal-700 to-emerald-700 px-6 sm:px-8 py-6 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-teal-200">E-Tiket Resmi WisataKita</p>
                <h2 class="mt-1 text-2xl font-extrabold">{{ $booking->destination->name }}</h2>
                <p class="text-sm text-teal-100">{{ $booking->destination->location }}</p>
            </div>
            <div class="text-left sm:text-right">
                <span class="inline-block rounded-full border px-3 py-1 text-xs font-bold {{ $booking->ticket->isExpired() ? 'bg-rose-500/30 border-rose-300 text-white' : ($booking->ticket->status === 'active' ? 'bg-emerald-400/20 border-emerald-300 text-white' : 'bg-white/20 border-white/30 text-white') }}">
                    {{ $booking->ticket->statusLabel() }}
                </span>
            </div>
        </div>

        @if ($booking->ticket->isExpired())
            <div class="bg-rose-50 border-b border-rose-200 px-6 sm:px-8 py-3.5 text-xs sm:text-sm text-rose-800 flex items-start gap-3">
                <svg class="h-5 w-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <div>
                    <strong class="font-bold">TIKET HANGUS / KEDALUWARSA:</strong>
                    Masa berlaku tiket ini telah habis karena tanggal kunjungan ({{ $booking->ticket->visit_date->translatedFormat('d F Y') }}) telah terlewat. Tiket ini tidak dapat digunakan lagi di lokasi wisata.
                </div>
            </div>
        @endif

        <div class="p-6 sm:p-8 grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
            <div class="md:col-span-7 space-y-4">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-xs text-slate-500">Kode Tiket</p>
                        <p class="font-mono font-bold text-slate-900">{{ $booking->ticket->ticket_code }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Kode Pemesanan</p>
                        <p class="font-mono font-semibold text-slate-800">{{ $booking->booking_code }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Nama Pelanggan</p>
                        <p class="font-semibold text-slate-900">{{ $booking->visitor_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Jumlah Tiket</p>
                        <p class="font-bold text-teal-700">{{ $booking->ticket->quantity }} Orang</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Tanggal Kunjungan</p>
                        <p class="font-bold text-slate-900">{{ $booking->ticket->visit_date->translatedFormat('d F Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500">Total Terbayar</p>
                        <p class="font-bold text-slate-900">{{ $booking->formatted_total }}</p>
                    </div>
                </div>

                @if ($booking->ticket->validated_at)
                    <div class="rounded-xl bg-slate-100 p-3 text-xs text-slate-700">
                        Tiket telah divalidasi pada <strong>{{ $booking->ticket->validated_at->translatedFormat('d M Y H:i') }}</strong>
                        oleh {{ $booking->ticket->validator?->name ?? 'Petugas' }}.
                    </div>
                @endif
            </div>

            <div class="md:col-span-5 flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-100 text-teal-700 mb-3">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z" /></svg>
                </span>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Kode Tiket Resmi</p>
                <p class="mt-1.5 font-mono text-lg font-extrabold text-slate-900 tracking-wide">{{ $booking->ticket->ticket_code }}</p>
                <p class="mt-2 text-xs text-slate-500 leading-relaxed">Tunjukkan Kode Tiket ini kepada petugas loket saat kedatangan untuk verifikasi masuk.</p>
            </div>
        </div>

        @if ($ticketTerms)
            <div class="bg-slate-50 border-t border-slate-200 px-6 sm:px-8 py-4 text-xs text-slate-600">
                <p class="font-bold text-slate-800 mb-1">Ketentuan Penggunaan Tiket:</p>
                <div class="whitespace-pre-line leading-relaxed">{{ $ticketTerms }}</div>
            </div>
        @endif
    </div>
</div>
@endsection
