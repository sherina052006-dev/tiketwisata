@extends('layouts.dashboard')

@section('title', 'Manajemen Pemesanan')
@section('page_title', 'Semua Data Pemesanan')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
    <form action="{{ route('admin.bookings.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
        <div class="sm:col-span-4">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode, nama pemesan..."
                   class="w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-teal-600 focus:outline-none">
        </div>
        <div class="sm:col-span-4">
            <select name="destination_id" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-teal-600 focus:outline-none">
                <option value="">Semua Destinasi</option>
                @foreach ($destinations as $d)
                    <option value="{{ $d->id }}" @selected($destinationId == $d->id)>{{ $d->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2">
            <select name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-teal-600 focus:outline-none">
                <option value="">Semua Status</option>
                <option value="pending_payment" @selected($status === 'pending_payment')>Menunggu Bayar</option>
                <option value="awaiting_verification" @selected($status === 'awaiting_verification')>Menunggu Verifikasi</option>
                <option value="paid" @selected($status === 'paid')>Lunas</option>
                <option value="completed" @selected($status === 'completed')>Selesai</option>
                <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
                <option value="cancelled" @selected($status === 'cancelled')>Dibatalkan</option>
            </select>
        </div>
        <div class="sm:col-span-2">
            <button type="submit" class="w-full rounded-xl bg-teal-600 hover:bg-teal-700 px-4 py-2 text-sm font-semibold text-white cursor-pointer">Filter</button>
        </div>
    </form>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Kode</th>
                    <th class="px-5 py-3.5">Pelanggan</th>
                    <th class="px-5 py-3.5">Destinasi</th>
                    <th class="px-5 py-3.5">Kunjungan</th>
                    <th class="px-5 py-3.5">Jumlah</th>
                    <th class="px-5 py-3.5">Total</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($bookings as $b)
                    <tr>
                        <td class="px-5 py-4 font-mono text-xs font-bold text-slate-900">{{ $b->booking_code }}</td>
                        <td class="px-5 py-4">
                            <p class="font-bold text-slate-900">{{ $b->visitor_name }}</p>
                            <p class="text-xs text-slate-500">{{ $b->visitor_phone }}</p>
                        </td>
                        <td class="px-5 py-4 text-slate-700">{{ $b->destination->name }}</td>
                        <td class="px-5 py-4 text-slate-700">{{ $b->visit_date->translatedFormat('d M Y') }}</td>
                        <td class="px-5 py-4 font-semibold text-slate-900">{{ $b->quantity }} Orang</td>
                        <td class="px-5 py-4 font-bold text-slate-900">{{ $b->formatted_total }}</td>
                        <td class="px-5 py-4">
                            <span class="inline-block rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $b->statusBadgeClass() }}">
                                {{ $b->statusLabel() }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.bookings.show', $b->booking_code) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-8 text-center text-sm text-slate-500">Tidak ada pemesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-slate-100">{{ $bookings->links() }}</div>
</div>
@endsection
