@extends('layouts.dashboard')

@section('title', 'Pemesanan Masuk')
@section('page_title', 'Pemesanan Destinasi Saya')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <form action="{{ route('pengelola.bookings.index') }}" method="GET" class="flex gap-2">
        <select name="status" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
            <option value="">Semua Status</option>
            <option value="pending_payment" @selected($status === 'pending_payment')>Menunggu Pembayaran</option>
            <option value="awaiting_verification" @selected($status === 'awaiting_verification')>Menunggu Verifikasi</option>
            <option value="paid" @selected($status === 'paid')>Lunas</option>
            <option value="completed" @selected($status === 'completed')>Selesai</option>
            <option value="cancelled" @selected($status === 'cancelled')>Dibatalkan</option>
        </select>
        <button type="submit" class="rounded-xl bg-teal-600 hover:bg-teal-700 px-4 py-2 text-sm font-semibold text-white">Filter</button>
    </form>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Kode</th>
                    <th class="px-5 py-3.5">Destinasi</th>
                    <th class="px-5 py-3.5">Pengunjung</th>
                    <th class="px-5 py-3.5">Kunjungan</th>
                    <th class="px-5 py-3.5">Total</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($bookings as $b)
                    <tr>
                        <td class="px-5 py-4 font-mono font-bold text-slate-900">{{ $b->booking_code }}</td>
                        <td class="px-5 py-4">
                            <p class="font-semibold text-slate-900">{{ $b->destination->name }}</p>
                            <p class="text-xs text-slate-500">{{ $b->destination->province?->name ?? $b->destination->location }}</p>
                        </td>
                        <td class="px-5 py-4 text-slate-700">{{ $b->visitor_name }} ({{ $b->quantity }} tiket)</td>
                        <td class="px-5 py-4 text-slate-700">{{ $b->visit_date->translatedFormat('d M Y') }}</td>
                        <td class="px-5 py-4 font-bold text-teal-700">{{ $b->formatted_total }}</td>
                        <td class="px-5 py-4">
                            <span class="inline-block rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $b->statusBadgeClass() }}">
                                {{ $b->statusLabel() }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('pengelola.bookings.show', $b->booking_code) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-sm text-slate-500">Belum ada pemesanan untuk destinasi Anda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-slate-100">{{ $bookings->links() }}</div>
</div>
@endsection
