@extends('layouts.dashboard')

@section('title', 'Daftar Tiket Pengunjung')
@section('page_title', 'Daftar Tiket Pengunjung')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
    <form action="{{ route('petugas.tickets') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
        <div class="sm:col-span-5">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode tiket, kode booking, atau nama..."
                   class="w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-teal-600 focus:outline-none">
        </div>
        <div class="sm:col-span-4">
            <select name="filter" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-teal-600 focus:outline-none">
                <option value="today" @selected($filter === 'today')>Kunjungan Hari Ini</option>
                <option value="active" @selected($filter === 'active')>Tiket Aktif (Belum Dipakai)</option>
                <option value="used" @selected($filter === 'used')>Tiket Sudah Digunakan</option>
                <option value="all" @selected($filter === 'all')>Semua Tiket Terbayar</option>
            </select>
        </div>
        <div class="sm:col-span-3 flex gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-teal-600 hover:bg-teal-700 px-4 py-2 text-sm font-semibold text-white cursor-pointer">Tampilkan</button>
        </div>
    </form>
</div>

@if ($tickets->isEmpty())
    @include('components.empty-state', ['title' => 'Tidak Ada Tiket', 'description' => 'Tidak ada data tiket untuk filter yang dipilih.'])
@else
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Kode Tiket</th>
                        <th class="px-5 py-3.5">Pengunjung</th>
                        <th class="px-5 py-3.5">Destinasi</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5">Jumlah</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($tickets as $ticket)
                        <tr>
                            <td class="px-5 py-4 font-mono text-xs font-bold text-slate-900">{{ $ticket->ticket_code }}</td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-900">{{ $ticket->booking->visitor_name }}</p>
                                <p class="text-xs text-slate-500">{{ $ticket->booking->booking_code }}</p>
                            </td>
                            <td class="px-5 py-4 text-slate-700">{{ $ticket->booking->destination->name }}</td>
                            <td class="px-5 py-4 text-slate-700">{{ $ticket->visit_date->translatedFormat('d M Y') }}</td>
                            <td class="px-5 py-4 font-semibold text-slate-900">{{ $ticket->quantity }} Orang</td>
                            <td class="px-5 py-4">
                                <span class="inline-block rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $ticket->statusBadgeClass() }}">
                                    {{ $ticket->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                @if ($ticket->status === 'active')
                                    <form action="{{ route('petugas.verify') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="code" value="{{ $ticket->ticket_code }}">
                                        <input type="hidden" name="mode" value="validate">
                                        <button type="submit" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-3 py-1.5 text-xs font-bold text-white cursor-pointer">
                                            Tandai Masuk
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">{{ $ticket->validated_at?->translatedFormat('d M H:i') }}</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-slate-100">{{ $tickets->links() }}</div>
    </div>
@endif
@endsection
