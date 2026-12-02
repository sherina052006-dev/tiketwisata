@extends('layouts.dashboard')

@section('title', 'Dashboard Pelanggan')
@section('page_title', 'Dashboard Pelanggan')

@section('content')
<div class="rounded-3xl bg-gradient-to-r from-teal-700 to-emerald-700 p-6 sm:p-8 text-white shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <p class="text-xs font-semibold uppercase tracking-wider text-teal-200">Selamat Datang</p>
        <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold">Halo, {{ $user->name }}!</h2>
        <p class="mt-1 text-sm text-teal-100">Pantau status pemesanan, pembayaran manual, dan tiket digital Anda di sini.</p>
    </div>
    <a href="{{ route('destinations.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-white text-teal-800 px-5 py-3 text-sm font-bold shadow-sm hover:bg-teal-50 transition shrink-0">
        <span>Pesan Tiket Baru</span>
        <span>&rarr;</span>
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pemesanan</p>
        <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ number_format($totalBookings) }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tiket Aktif</p>
        <p class="mt-2 text-2xl font-extrabold text-emerald-700">{{ number_format($activeTicketsCount) }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Menunggu Bayar / Verifikasi</p>
        <p class="mt-2 text-2xl font-extrabold text-amber-600">{{ number_format($awaitingCount) }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Transaksi Lunas</p>
        <p class="mt-2 text-2xl font-extrabold text-teal-700">Rp {{ number_format($totalSpent, 0, ',', '.') }}</p>
    </div>
</div>

@if ($activeTickets->isNotEmpty())
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-900">Tiket Aktif Siap Digunakan</h3>
            <a href="{{ route('pelanggan.bookings.index', ['status' => 'paid']) }}" class="text-xs font-semibold text-teal-700 hover:underline">Lihat semua</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach ($activeTickets as $ticket)
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50/50 p-4 flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <p class="font-mono text-xs font-bold text-emerald-800">{{ $ticket->ticket_code }}</p>
                        <h4 class="mt-1 font-bold text-slate-900 truncate">{{ $ticket->booking->destination->name }}</h4>
                        <p class="mt-0.5 text-xs text-slate-600">
                            Kunjungan: <strong>{{ $ticket->visit_date->translatedFormat('d M Y') }}</strong> &bull; {{ $ticket->quantity }} Tiket
                        </p>
                    </div>
                    <div class="flex flex-col gap-2 shrink-0">
                        <a href="{{ route('pelanggan.bookings.ticket', $ticket->booking->booking_code) }}" class="rounded-lg bg-teal-600 px-3 py-1.5 text-xs font-semibold text-white text-center hover:bg-teal-700">Lihat QR</a>
                        <a href="{{ route('pelanggan.bookings.ticket.pdf', $ticket->booking->booking_code) }}" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 text-center hover:bg-slate-50">Unduh PDF</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-base font-bold text-slate-900">Riwayat Pemesanan Terbaru</h3>
        <a href="{{ route('pelanggan.bookings.index') }}" class="text-xs font-semibold text-teal-700 hover:underline">Lihat semua &rarr;</a>
    </div>

    @if ($recentBookings->isEmpty())
        @include('components.empty-state', [
            'title' => 'Belum Ada Pemesanan',
            'description' => 'Anda belum pernah memesan tiket wisata. Jelajahi destinasi seru sekarang!',
            'actionUrl' => route('destinations.index'),
            'actionText' => 'Cari Destinasi Wisata',
        ])
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="py-3 pr-4">Kode</th>
                        <th class="py-3 pr-4">Destinasi</th>
                        <th class="py-3 pr-4">Kunjungan</th>
                        <th class="py-3 pr-4">Total</th>
                        <th class="py-3 pr-4">Status</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($recentBookings as $booking)
                        <tr>
                            <td class="py-3.5 pr-4 font-mono text-xs font-bold text-slate-800">{{ $booking->booking_code }}</td>
                            <td class="py-3.5 pr-4 font-semibold text-slate-900">{{ $booking->destination->name }}</td>
                            <td class="py-3.5 pr-4 text-slate-600">{{ $booking->visit_date->translatedFormat('d M Y') }} ({{ $booking->quantity }}x)</td>
                            <td class="py-3.5 pr-4 font-bold text-slate-900">{{ $booking->formatted_total }}</td>
                            <td class="py-3.5 pr-4">
                                <span class="inline-block rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $booking->statusBadgeClass() }}">
                                    {{ $booking->statusLabel() }}
                                </span>
                            </td>
                            <td class="py-3.5 text-right space-x-2 whitespace-nowrap">
                                @if ($booking->canUploadProof())
                                    <a href="{{ route('pelanggan.bookings.payment', $booking->booking_code) }}" class="rounded-lg bg-amber-500 hover:bg-amber-600 px-3 py-1.5 text-xs font-bold text-white">Bayar</a>
                                @endif
                                @if ($booking->canDownloadTicket())
                                    <a href="{{ route('pelanggan.bookings.ticket', $booking->booking_code) }}" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-3 py-1.5 text-xs font-bold text-white">E-Tiket</a>
                                @endif
                                <a href="{{ route('pelanggan.bookings.show', $booking->booking_code) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
