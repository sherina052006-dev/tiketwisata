@extends('layouts.dashboard')

@section('title', 'Dashboard Petugas')
@section('page_title', 'Dashboard Petugas Tiket')

@section('content')
<div class="rounded-3xl bg-gradient-to-r from-slate-900 to-teal-900 p-6 sm:p-8 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <p class="text-xs font-semibold uppercase tracking-wider text-teal-300">Loket Pemeriksaan Tiket</p>
        <h2 class="mt-1 text-2xl font-extrabold">Siap Memvalidasi Pengunjung Hari Ini</h2>
        <p class="mt-1 text-sm text-slate-300">Masukkan kode tiket pengunjung atau validasi langsung dari daftar tiket aktif hari ini.</p>
    </div>
    <a href="{{ route('petugas.scanner') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 hover:bg-teal-400 text-slate-950 px-5 py-3 text-sm font-extrabold shadow-sm transition shrink-0">
        <span>Validasi Kode Tiket</span>
        <span>&rarr;</span>
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Perlu Diperiksa Hari Ini</p>
        <p class="mt-2 text-3xl font-extrabold text-amber-600">{{ number_format($pendingTodayCount) }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tervalidasi Hari Ini</p>
        <p class="mt-2 text-3xl font-extrabold text-emerald-700">{{ number_format($validatedTodayCount) }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Validasi Anda</p>
        <p class="mt-2 text-3xl font-extrabold text-teal-700">{{ number_format($totalValidatedByMe) }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-900">Tiket Aktif Hari Ini</h3>
            <a href="{{ route('petugas.tickets') }}" class="text-xs font-semibold text-teal-700 hover:underline">Lihat semua</a>
        </div>
        @if ($todayTickets->isEmpty())
            <p class="text-sm text-slate-500 py-6 text-center">Belum ada tiket aktif tersisa untuk kunjungan hari ini.</p>
        @else
            <div class="space-y-3">
                @foreach ($todayTickets as $ticket)
                    <div class="rounded-xl border border-slate-200 p-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-mono text-xs font-bold text-teal-700">{{ $ticket->ticket_code }}</p>
                            <p class="font-semibold text-sm text-slate-900 truncate">{{ $ticket->booking->visitor_name }} ({{ $ticket->quantity }} org)</p>
                            <p class="text-xs text-slate-500 truncate">{{ $ticket->booking->destination->name }}</p>
                        </div>
                        <form action="{{ route('petugas.verify') }}" method="POST">
                            @csrf
                            <input type="hidden" name="code" value="{{ $ticket->ticket_code }}">
                            <input type="hidden" name="mode" value="validate">
                            <button type="submit" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-3 py-1.5 text-xs font-bold text-white cursor-pointer">
                                Validasi
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-900">Riwayat Pemeriksaan Terbaru</h3>
            <a href="{{ route('petugas.history') }}" class="text-xs font-semibold text-teal-700 hover:underline">Lihat semua</a>
        </div>
        @if ($recentValidations->isEmpty())
            <p class="text-sm text-slate-500 py-6 text-center">Belum ada aktivitas pemeriksaan tiket.</p>
        @else
            <div class="space-y-3">
                @foreach ($recentValidations as $log)
                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-3.5 flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-mono text-xs font-bold text-slate-800 truncate">{{ $log->ticket?->ticket_code ?? $log->scanned_code }}</p>
                            <p class="text-xs text-slate-600 mt-0.5">{{ $log->notes }}</p>
                            <p class="text-[11px] text-slate-400 mt-1">{{ $log->validated_at->translatedFormat('d M Y H:i') }} &bull; {{ $log->petugas->name }}</p>
                        </div>
                        <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-bold shrink-0 {{ $log->resultBadgeClass() }}">
                            {{ $log->resultLabel() }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
