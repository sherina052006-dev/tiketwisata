@extends('layouts.dashboard')

@section('title', 'Pemesanan Saya')
@section('page_title', 'Riwayat Pemesanan Tiket')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
    <form action="{{ route('pelanggan.bookings.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
        <div class="sm:col-span-5">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode pemesanan atau nama wisata..."
                   class="w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-teal-600 focus:outline-none">
        </div>
        <div class="sm:col-span-4">
            <select name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-teal-600 focus:outline-none">
                <option value="">Semua Status</option>
                <option value="pending_payment" @selected($status === 'pending_payment')>Menunggu Pembayaran</option>
                <option value="awaiting_verification" @selected($status === 'awaiting_verification')>Menunggu Verifikasi</option>
                <option value="paid" @selected($status === 'paid')>Lunas / Tiket Aktif</option>
                <option value="completed" @selected($status === 'completed')>Selesai Digunakan</option>
                <option value="rejected" @selected($status === 'rejected')>Pembayaran Ditolak</option>
                <option value="cancelled" @selected($status === 'cancelled')>Dibatalkan</option>
            </select>
        </div>
        <div class="sm:col-span-3 flex gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-teal-600 hover:bg-teal-700 px-4 py-2 text-sm font-semibold text-white cursor-pointer">Filter</button>
            @if ($search !== '' || $status !== '')
                <a href="{{ route('pelanggan.bookings.index') }}" class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
            @endif
        </div>
    </form>
</div>

@if ($bookings->isEmpty())
    @include('components.empty-state', [
        'title' => 'Tidak Ada Pemesanan',
        'description' => 'Belum ada riwayat pemesanan yang sesuai dengan filter Anda.',
        'actionUrl' => route('destinations.index'),
        'actionText' => 'Pesan Tiket Wisata',
    ])
@else
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Kode Pesanan</th>
                        <th class="px-5 py-3.5">Destinasi</th>
                        <th class="px-5 py-3.5">Tanggal Kunjungan</th>
                        <th class="px-5 py-3.5">Jumlah</th>
                        <th class="px-5 py-3.5">Total Harga</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($bookings as $booking)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-4 font-mono text-xs font-bold text-slate-800">{{ $booking->booking_code }}</td>
                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-900">{{ $booking->destination->name }}</p>
                                <p class="text-xs text-slate-500">{{ $booking->destination->location }}</p>
                            </td>
                            <td class="px-5 py-4 text-slate-700">{{ $booking->visit_date->translatedFormat('d M Y') }}</td>
                            <td class="px-5 py-4 text-slate-700">{{ $booking->quantity }} Tiket</td>
                            <td class="px-5 py-4 font-bold text-slate-900">{{ $booking->formatted_total }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-block rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $booking->statusBadgeClass() }}">
                                    {{ $booking->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                                @if ($booking->canUploadProof())
                                    <a href="{{ route('pelanggan.bookings.payment', $booking->booking_code) }}" class="inline-block rounded-lg bg-amber-500 hover:bg-amber-600 px-3 py-1.5 text-xs font-bold text-white">Bayar Sekarang</a>
                                @endif
                                @if ($booking->canDownloadTicket())
                                    <a href="{{ route('pelanggan.bookings.ticket', $booking->booking_code) }}" class="inline-block rounded-lg bg-emerald-600 hover:bg-emerald-700 px-3 py-1.5 text-xs font-bold text-white">Tiket QR</a>
                                @endif
                                <a href="{{ route('pelanggan.bookings.show', $booking->booking_code) }}" class="inline-block rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-slate-100">
            {{ $bookings->links() }}
        </div>
    </div>
@endif
@endsection
