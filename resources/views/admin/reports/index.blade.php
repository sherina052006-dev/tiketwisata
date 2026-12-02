@extends('layouts.dashboard')

@section('title', 'Laporan Transaksi & Pemesanan')
@section('page_title', 'Laporan Transaksi & Rekapitulasi')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
    <form action="{{ route('admin.reports.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
        <div class="sm:col-span-3">
            <label class="block text-xs font-semibold text-slate-700 mb-1">Mulai Tanggal</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-teal-600 focus:outline-none">
        </div>
        <div class="sm:col-span-3">
            <label class="block text-xs font-semibold text-slate-700 mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ $endDate }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-teal-600 focus:outline-none">
        </div>
        <div class="sm:col-span-3">
            <label class="block text-xs font-semibold text-slate-700 mb-1">Destinasi</label>
            <select name="destination_id" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-teal-600 focus:outline-none">
                <option value="">Semua Destinasi</option>
                @foreach ($destinations as $d)
                    <option value="{{ $d->id }}" @selected($destinationId == $d->id)>{{ $d->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-3 flex gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-teal-600 hover:bg-teal-700 px-4 py-2 text-sm font-semibold text-white cursor-pointer">Filter</button>
            <a href="{{ route('admin.reports.export', request()->query()) }}" class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 px-3 py-2 text-xs font-bold text-slate-700 flex items-center gap-1">
                CSV
            </a>
        </div>
    </form>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Transaksi Dibuat</p>
        <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ number_format($summary['total_bookings']) }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Transaksi Lunas / Valid</p>
        <p class="mt-2 text-2xl font-extrabold text-teal-700">{{ number_format($summary['paid_bookings']) }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tiket Terjual</p>
        <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ number_format($summary['total_tickets']) }} Orang</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pendapatan Terverifikasi</p>
        <p class="mt-2 text-2xl font-extrabold text-emerald-700">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</p>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
        <h3 class="text-base font-bold text-slate-900">Rincian Data Pemesanan</h3>
        <span class="text-xs text-slate-500">Periode {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</span>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Tanggal</th>
                    <th class="px-5 py-3.5">Kode</th>
                    <th class="px-5 py-3.5">Pelanggan</th>
                    <th class="px-5 py-3.5">Destinasi</th>
                    <th class="px-5 py-3.5">Kunjungan</th>
                    <th class="px-5 py-3.5">Jumlah</th>
                    <th class="px-5 py-3.5">Total Harga</th>
                    <th class="px-5 py-3.5">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($bookings as $b)
                    <tr>
                        <td class="px-5 py-4 text-xs text-slate-500">{{ $b->created_at->translatedFormat('d M Y H:i') }}</td>
                        <td class="px-5 py-4 font-mono text-xs font-bold text-slate-900">{{ $b->booking_code }}</td>
                        <td class="px-5 py-4 font-semibold text-slate-800">{{ $b->visitor_name }}</td>
                        <td class="px-5 py-4 text-slate-700">{{ $b->destination->name }}</td>
                        <td class="px-5 py-4 text-slate-700">{{ $b->visit_date->translatedFormat('d M Y') }}</td>
                        <td class="px-5 py-4 font-semibold text-slate-900">{{ $b->quantity }} Orang</td>
                        <td class="px-5 py-4 font-bold text-teal-700">{{ $b->formatted_total }}</td>
                        <td class="px-5 py-4">
                            <span class="inline-block rounded-full border px-2 py-0.5 text-[11px] font-semibold {{ $b->statusBadgeClass() }}">
                                {{ $b->statusLabel() }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-8 text-center text-sm text-slate-500">Tidak ada data transaksi pada rentang tanggal ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-slate-100">{{ $bookings->links() }}</div>
</div>
@endsection
