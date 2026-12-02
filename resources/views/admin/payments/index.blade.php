@extends('layouts.dashboard')

@section('title', 'Verifikasi Pembayaran Manual')
@section('page_title', 'Verifikasi Pembayaran Manual')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <a href="{{ route('admin.payments.index', ['status' => 'pending_verification']) }}" class="rounded-2xl border p-4 bg-white hover:border-amber-400 transition {{ $status === 'pending_verification' ? 'border-amber-400 ring-2 ring-amber-400/20' : 'border-slate-200' }}">
        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Menunggu Verifikasi</p>
        <p class="mt-2 text-2xl font-extrabold text-amber-600">{{ number_format($counts['pending_verification']) }}</p>
    </a>
    <a href="{{ route('admin.payments.index', ['status' => 'approved']) }}" class="rounded-2xl border p-4 bg-white hover:border-emerald-400 transition {{ $status === 'approved' ? 'border-emerald-400 ring-2 ring-emerald-400/20' : 'border-slate-200' }}">
        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Disetujui / Berhasil</p>
        <p class="mt-2 text-2xl font-extrabold text-emerald-700">{{ number_format($counts['approved']) }}</p>
    </a>
    <a href="{{ route('admin.payments.index', ['status' => 'rejected']) }}" class="rounded-2xl border p-4 bg-white hover:border-rose-400 transition {{ $status === 'rejected' ? 'border-rose-400 ring-2 ring-rose-400/20' : 'border-slate-200' }}">
        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Ditolak</p>
        <p class="mt-2 text-2xl font-extrabold text-rose-700">{{ number_format($counts['rejected']) }}</p>
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
    <form action="{{ route('admin.payments.index') }}" method="GET" class="flex gap-2">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode pembayaran, kode booking, nama pengirim..."
               class="flex-1 rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-teal-600 focus:outline-none">
        <input type="hidden" name="status" value="{{ $status }}">
        <button type="submit" class="rounded-xl bg-teal-600 hover:bg-teal-700 px-5 py-2 text-sm font-semibold text-white">Cari</button>
        @if ($search !== '' || $status !== '')
            <a href="{{ route('admin.payments.index') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
        @endif
    </form>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Kode Pembayaran</th>
                    <th class="px-5 py-3.5">Kode Pemesanan</th>
                    <th class="px-5 py-3.5">Pengirim</th>
                    <th class="px-5 py-3.5">Rekening Tujuan</th>
                    <th class="px-5 py-3.5">Nominal</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($payments as $p)
                    <tr>
                        <td class="px-5 py-4 font-mono text-xs font-bold text-slate-900">{{ $p->payment_code }}</td>
                        <td class="px-5 py-4 font-mono text-xs text-slate-700">{{ $p->booking->booking_code }}</td>
                        <td class="px-5 py-4">
                            <p class="font-bold text-slate-900">{{ $p->sender_name ?? '-' }}</p>
                            <p class="text-xs text-slate-500">{{ $p->sender_bank ?? '-' }}</p>
                        </td>
                        <td class="px-5 py-4 text-xs text-slate-700">{{ $p->bank_name }}</td>
                        <td class="px-5 py-4 font-bold text-teal-700">{{ $p->formatted_amount }}</td>
                        <td class="px-5 py-4">
                            <span class="inline-block rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $p->statusBadgeClass() }}">
                                {{ $p->statusLabel() }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.payments.show', $p) }}" class="rounded-lg bg-teal-600 hover:bg-teal-700 px-3 py-1.5 text-xs font-bold text-white">
                                {{ $p->status === 'pending_verification' ? 'Periksa' : 'Detail' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-sm text-slate-500">Tidak ada transaksi pembayaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-slate-100">{{ $payments->links() }}</div>
</div>
@endsection
