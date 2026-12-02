@extends('layouts.dashboard')

@section('title', 'Verifikasi Pembayaran ' . $payment->payment_code)
@section('page_title', 'Pemeriksaan Pembayaran Manual')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <a href="{{ route('admin.payments.index') }}" class="text-sm font-semibold text-slate-600 hover:text-teal-700">&larr; Kembali ke Daftar Pembayaran</a>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Bukti Gambar -->
        <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h3 class="text-base font-bold text-slate-900">Bukti Transfer Pengunjung</h3>
            @if ($payment->proof_path)
                <div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-900/5">
                    <img src="{{ route('payments.proof', $payment) }}" alt="Bukti Transfer" class="w-full h-auto max-h-[500px] object-contain mx-auto">
                </div>
                <div class="flex justify-end">
                    <a href="{{ route('payments.proof', $payment) }}" target="_blank" class="text-xs font-semibold text-teal-700 hover:underline">Buka Gambar Ukuran Penuh &rarr;</a>
                </div>
            @else
                <div class="rounded-xl border border-dashed border-slate-300 p-10 text-center text-xs text-slate-500">
                    Pelanggan belum mengunggah gambar bukti transfer.
                </div>
            @endif
        </div>

        <!-- Detail & Tombol Aksi -->
        <div class="lg:col-span-6 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <span class="font-mono font-extrabold text-slate-900">{{ $payment->payment_code }}</span>
                    <span class="rounded-full border px-2.5 py-0.5 text-xs font-bold {{ $payment->statusBadgeClass() }}">
                        {{ $payment->statusLabel() }}
                    </span>
                </div>

                <dl class="mt-4 space-y-2.5 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Nominal Wajib</dt>
                        <dd class="font-bold text-teal-700 text-base">{{ $payment->formatted_amount }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Rekening Tujuan</dt>
                        <dd class="font-semibold text-slate-800">{{ $payment->bank_name }} - {{ $payment->account_number }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Pengirim (Transfer)</dt>
                        <dd class="font-semibold text-slate-800">{{ $payment->sender_name ?? '-' }} ({{ $payment->sender_bank ?? '-' }})</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Destinasi</dt>
                        <dd class="text-slate-800">{{ $payment->booking->destination->name }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Tanggal Kunjungan</dt>
                        <dd class="text-slate-800">{{ $payment->booking->visit_date->translatedFormat('d M Y') }} ({{ $payment->booking->quantity }} Tiket)</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Pemesan</dt>
                        <dd class="text-slate-800">{{ $payment->booking->visitor_name }} ({{ $payment->booking->visitor_phone }})</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Waktu Unggah Bukti</dt>
                        <dd class="text-slate-800">{{ $payment->uploaded_at?->translatedFormat('d M Y H:i') ?? '-' }}</dd>
                    </div>
                </dl>

                @if ($payment->rejection_reason)
                    <div class="mt-4 rounded-xl bg-rose-50 border border-rose-200 p-3 text-xs text-rose-800">
                        <strong>Alasan Penolakan:</strong> {{ $payment->rejection_reason }}
                    </div>
                @endif
            </div>

            @if ($payment->status === 'pending_verification')
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-700">Tindakan Admin</h3>

                    <form action="{{ route('admin.payments.approve', $payment) }}" method="POST" onsubmit="return confirm('Setujui pembayaran ini? Tiket digital akan otomatis diterbitkan.')">
                        @csrf
                        <button type="submit" class="w-full rounded-xl bg-emerald-600 hover:bg-emerald-700 px-5 py-3 text-sm font-extrabold text-white shadow-sm transition cursor-pointer">
                            &check; Setujui Pembayaran & Terbitkan Tiket
                        </button>
                    </form>

                    <div class="pt-3 border-t border-slate-100">
                        <p class="text-xs font-semibold text-rose-700 mb-2">Tolak Pembayaran</p>
                        <form action="{{ route('admin.payments.reject', $payment) }}" method="POST" class="space-y-3" onsubmit="return confirm('Tolak pembayaran ini?')">
                            @csrf
                            <textarea name="rejection_reason" rows="2" required placeholder="Tulis alasan penolakan (contoh: nominal tidak sesuai / bukti transfer buram)..."
                                      class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs focus:border-rose-600 focus:outline-none"></textarea>
                            <button type="submit" class="w-full rounded-xl border border-rose-300 bg-rose-50 hover:bg-rose-100 px-4 py-2 text-xs font-bold text-rose-700 cursor-pointer">
                                Tolak Pembayaran Ini
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
