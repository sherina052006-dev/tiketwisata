@extends('layouts.dashboard')

@section('title', 'Detail Pemesanan ' . $booking->booking_code)
@section('page_title', 'Detail Pemesanan (Pengelola)')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('pengelola.bookings.index') }}" class="text-sm font-semibold text-slate-600 hover:text-teal-700">&larr; Kembali ke Daftar Pemesanan</a>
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
                <dd class="font-bold text-slate-900 mt-0.5">{{ $booking->destination->name }} ({{ $booking->destination->province?->name ?? $booking->destination->location }})</dd>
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
                <dt class="text-xs text-slate-500">Data Pengunjung</dt>
                <dd class="text-slate-800 mt-0.5">{{ $booking->visitor_name }} &bull; {{ $booking->visitor_phone }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-500">Email</dt>
                <dd class="text-slate-800 mt-0.5">{{ $booking->visitor_email }}</dd>
            </div>
        </dl>
    </div>
</div>
@endsection
