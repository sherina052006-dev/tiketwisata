@extends('layouts.dashboard')

@section('title', 'Validasi Kode Tiket')
@section('page_title', 'Validasi Kode Tiket')

@section('content')
@if (session('validation_outcome'))
    @php $outcome = session('validation_outcome'); @endphp
    <div class="rounded-2xl border p-5 {{ $outcome['valid'] ? 'bg-emerald-50 border-emerald-300 text-emerald-950' : 'bg-rose-50 border-rose-300 text-rose-950' }}">
        <div class="flex items-start gap-3">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl shrink-0 {{ $outcome['valid'] ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white' }}">
                @if ($outcome['valid'])
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                @else
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                @endif
            </span>
            <div>
                <h3 class="text-base font-extrabold">{{ $outcome['valid'] ? 'TIKET VALID & BERHASIL DIVALIDASI' : 'VALIDASI DITOLAK' }}</h3>
                <p class="text-sm mt-0.5">{{ $outcome['message'] }}</p>
            </div>
        </div>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Ticket Code Validation Form -->
    <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <h2 class="text-lg font-bold text-slate-900">Validasi Kode Tiket</h2>
        <p class="text-xs text-slate-500 mt-1">Masukkan kode tiket pengunjung (contoh: <code class="font-mono text-teal-700">TKT-WK-DEMO2026</code>) untuk verifikasi masuk.</p>

        <form action="{{ route('petugas.verify') }}" method="POST" class="mt-4 space-y-4" data-loading-form>
            @csrf
            <div>
                <label for="manual-code" class="block text-sm font-semibold text-slate-700">Kode Tiket</label>
                <input type="text" id="manual-code" name="code" required placeholder="TKT-WK-XXXXXXXX"
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 font-mono text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
            </div>
            <input type="hidden" name="mode" value="validate">
            <button type="submit" data-loading-text="Memvalidasi..." class="w-full rounded-xl bg-emerald-600 hover:bg-emerald-700 px-5 py-3 text-sm font-bold text-white shadow-sm transition cursor-pointer">
                Periksa & Tandai Tiket Sudah Digunakan
            </button>
        </form>
    </div>

    <!-- Recent Validations -->
    <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <h3 class="text-base font-bold text-slate-900 mb-3">Pemeriksaan Terakhir</h3>
        <div class="space-y-2.5">
            @forelse ($recentValidations as $log)
                <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 px-3.5 py-2.5 text-xs">
                    <div class="min-w-0">
                        <p class="font-mono font-bold text-slate-800 truncate">{{ $log->ticket?->ticket_code ?? $log->scanned_code }}</p>
                        <p class="text-slate-500 truncate">{{ $log->notes }}</p>
                    </div>
                    <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-bold shrink-0 {{ $log->resultBadgeClass() }}">
                        {{ $log->resultLabel() }}
                    </span>
                </div>
            @empty
                <p class="text-xs text-slate-500">Belum ada riwayat pemeriksaan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
