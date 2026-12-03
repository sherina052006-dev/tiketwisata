@extends('layouts.dashboard')

@section('title', 'Dashboard Pengelola Wisata')
@section('page_title', 'Dashboard Pengelola Wisata')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Destinasi Dikelola</p>
        <p class="mt-2 text-3xl font-extrabold text-teal-700">{{ number_format($totalDestinations) }}</p>
        <p class="mt-1 text-xs text-slate-500">Total destinasi milik Anda</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Destinasi Aktif</p>
        <p class="mt-2 text-3xl font-extrabold text-emerald-700">{{ number_format($activeDestinations) }}</p>
        <p class="mt-1 text-xs text-slate-500">Tampil di halaman publik</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pemesanan</p>
        <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ number_format($totalBookings) }}</p>
        <p class="mt-1 text-xs text-slate-500">Pemesanan ke wisata Anda</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pendapatan Lunas</p>
        <p class="mt-2 text-2xl font-extrabold text-teal-700">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        <p class="mt-1 text-xs text-slate-500">Dari tiket terbayar</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-900">Destinasi Wisata Saya</h3>
            <a href="{{ route('pengelola.destinations.create') }}" class="rounded-lg bg-teal-600 hover:bg-teal-700 px-3 py-1.5 text-xs font-bold text-white">+ Tambah Wisata</a>
        </div>

        @if ($myDestinations->isEmpty())
            <p class="text-sm text-slate-500 py-6 text-center">Belum ada destinasi yang Anda kelola.</p>
        @else
            <div class="space-y-3">
                @foreach ($myDestinations as $d)
                    <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 p-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <img src="{{ $d->image_url }}" alt="{{ $d->name }}" class="h-10 w-10 rounded-lg object-cover shrink-0">
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-slate-900 truncate">{{ $d->name }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ $d->province?->name ?? $d->location }} &bull; {{ $d->category?->name }}</p>
                            </div>
                        </div>
                        <a href="{{ route('pengelola.destinations.edit', $d) }}" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-teal-700 hover:bg-teal-50 shrink-0">Edit</a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-900">Pemesanan Terbaru</h3>
            <a href="{{ route('pengelola.bookings.index') }}" class="text-xs font-semibold text-teal-700 hover:underline">Lihat semua &rarr;</a>
        </div>

        @if ($recentBookings->isEmpty())
            <p class="text-sm text-slate-500 py-6 text-center">Belum ada pemesanan untuk destinasi Anda.</p>
        @else
            <div class="space-y-3">
                @foreach ($recentBookings as $b)
                    <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 p-3 text-xs">
                        <div class="min-w-0">
                            <p class="font-mono font-bold text-slate-900">{{ $b->booking_code }}</p>
                            <p class="text-slate-600 truncate mt-0.5">{{ $b->visitor_name }} ({{ $b->quantity }} tiket) &bull; {{ $b->destination->name }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="inline-block rounded-full border px-2 py-0.5 text-[10px] font-bold {{ $b->statusBadgeClass() }}">
                                {{ $b->statusLabel() }}
                            </span>
                            <p class="text-[11px] font-bold text-slate-800 mt-1">{{ $b->formatted_total }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
