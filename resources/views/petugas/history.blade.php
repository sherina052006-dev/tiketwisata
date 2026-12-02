@extends('layouts.dashboard')

@section('title', 'Riwayat Validasi Tiket')
@section('page_title', 'Riwayat Validasi Tiket')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
    <form action="{{ route('petugas.history') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
        <div class="sm:col-span-5">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode tiket..."
                   class="w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-teal-600 focus:outline-none">
        </div>
        <div class="sm:col-span-4">
            <select name="result" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-teal-600 focus:outline-none">
                <option value="">Semua Hasil</option>
                <option value="valid" @selected($result === 'valid')>Valid & Digunakan</option>
                <option value="already_used" @selected($result === 'already_used')>Sudah Pernah Digunakan</option>
                <option value="wrong_date" @selected($result === 'wrong_date')>Tanggal Tidak Sesuai</option>
                <option value="not_paid" @selected($result === 'not_paid')>Belum Dibayar</option>
                <option value="invalid_code" @selected($result === 'invalid_code')>Kode Tidak Valid</option>
            </select>
        </div>
        <div class="sm:col-span-3 flex gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-teal-600 hover:bg-teal-700 px-4 py-2 text-sm font-semibold text-white cursor-pointer">Filter</button>
        </div>
    </form>
</div>

@if ($validations->isEmpty())
    @include('components.empty-state', ['title' => 'Belum Ada Riwayat', 'description' => 'Belum ada log pemeriksaan tiket yang tercatat.'])
@else
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Waktu</th>
                        <th class="px-5 py-3.5">Kode Tiket</th>
                        <th class="px-5 py-3.5">Destinasi</th>
                        <th class="px-5 py-3.5">Petugas</th>
                        <th class="px-5 py-3.5">Hasil</th>
                        <th class="px-5 py-3.5">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($validations as $log)
                        <tr>
                            <td class="px-5 py-4 text-xs text-slate-600 whitespace-nowrap">{{ $log->validated_at->translatedFormat('d M Y H:i') }}</td>
                            <td class="px-5 py-4 font-mono text-xs font-bold text-slate-900">{{ $log->ticket?->ticket_code ?? $log->scanned_code }}</td>
                            <td class="px-5 py-4 text-slate-700">{{ $log->ticket?->booking?->destination?->name ?? '-' }}</td>
                            <td class="px-5 py-4 text-slate-700">{{ $log->petugas->name }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-block rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $log->resultBadgeClass() }}">
                                    {{ $log->resultLabel() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-600">{{ $log->notes }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-slate-100">{{ $validations->links() }}</div>
    </div>
@endif
@endsection
