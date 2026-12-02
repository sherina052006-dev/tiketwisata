@extends('layouts.dashboard')

@section('title', 'Pembayaran Manual ' . $booking->booking_code)
@section('page_title', 'Pembayaran Manual & Unggah Bukti')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <a href="{{ route('pelanggan.bookings.show', $booking->booking_code) }}" class="inline-block text-sm font-semibold text-slate-600 hover:text-teal-700">&larr; Kembali ke Detail Pemesanan</a>

    @if ($booking->latestPayment?->rejection_reason)
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900">
            <p class="font-bold">Pembayaran Sebelumnya Ditolak</p>
            <p class="mt-1">Alasan: {{ $booking->latestPayment->rejection_reason }}</p>
            <p class="mt-1 text-xs">Silakan unggah ulang bukti pembayaran yang benar di bawah ini.</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-6 space-y-5">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Ringkasan Tagihan</p>
                <div class="mt-3 flex items-baseline justify-between">
                    <span class="text-sm text-slate-600">Kode Pemesanan</span>
                    <span class="font-mono font-bold text-slate-900">{{ $booking->booking_code }}</span>
                </div>
                <div class="mt-2 flex items-baseline justify-between">
                    <span class="text-sm text-slate-600">Destinasi</span>
                    <span class="font-semibold text-slate-900">{{ $booking->destination->name }}</span>
                </div>
                <div class="mt-2 flex items-baseline justify-between">
                    <span class="text-sm text-slate-600">Tanggal & Jumlah</span>
                    <span class="text-slate-800">{{ $booking->visit_date->translatedFormat('d M Y') }} ({{ $booking->quantity }} Tiket)</span>
                </div>
                <div class="mt-4 pt-4 border-t border-slate-100 flex items-baseline justify-between">
                    <span class="font-bold text-slate-900">Total Pembayaran</span>
                    <span class="text-2xl font-extrabold text-teal-700">{{ $booking->formatted_total }}</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h3 class="text-base font-bold text-slate-900">Rekening Transfer Resmi</h3>
                <div class="space-y-3">
                    @foreach ($bankAccounts as $bank)
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-sm font-extrabold text-teal-800">{{ $bank['bank_name'] }}</p>
                            <p class="mt-1 font-mono text-lg font-bold text-slate-900 tracking-wide">{{ $bank['account_number'] }}</p>
                            <p class="text-xs text-slate-600 mt-0.5">a.n. <strong>{{ $bank['account_holder'] }}</strong></p>
                        </div>
                    @endforeach
                </div>

                @if ($instructions)
                    <div class="pt-3 border-t border-slate-100">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-600">Instruksi Pembayaran</h4>
                        <div class="mt-2 text-xs text-slate-600 whitespace-pre-line leading-relaxed">{{ $instructions }}</div>
                    </div>
                @endif
            </div>
        </div>

        <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <h3 class="text-lg font-bold text-slate-900">Unggah Bukti Transfer</h3>
            <p class="mt-1 text-xs text-slate-500">Pastikan nominal transfer sesuai dengan total tagihan di atas. Verifikasi dilakukan manual oleh admin.</p>

            <form action="{{ route('pelanggan.bookings.upload-proof', $booking->booking_code) }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4" data-loading-form>
                @csrf

                <div>
                    <label for="bank_account_index" class="block text-sm font-semibold text-slate-700">Rekening Tujuan Transfer</label>
                    <select id="bank_account_index" name="bank_account_index" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-teal-600 focus:outline-none">
                        @foreach ($bankAccounts as $idx => $bank)
                            <option value="{{ $idx }}" @selected(old('bank_account_index') == $idx)>
                                {{ $bank['bank_name'] }} — {{ $bank['account_number'] }} ({{ $bank['account_holder'] }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="sender_bank" class="block text-sm font-semibold text-slate-700">Bank Pengirim</label>
                    <input type="text" id="sender_bank" name="sender_bank" value="{{ old('sender_bank') }}" required placeholder="Contoh: BCA / BRI / Mandiri / DANA"
                           class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
                </div>

                <div>
                    <label for="sender_name" class="block text-sm font-semibold text-slate-700">Nama Pemilik Rekening Pengirim</label>
                    <input type="text" id="sender_name" name="sender_name" value="{{ old('sender_name', auth()->user()->name) }}" required placeholder="Sesuai nama di bukti transfer"
                           class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
                </div>

                <div>
                    <label for="proof" class="block text-sm font-semibold text-slate-700">Foto / Screenshot Bukti Pembayaran</label>
                    <input type="file" id="proof" name="proof" accept="image/jpeg,image/png,image/webp" required
                           class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2 text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-teal-600 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-teal-700">
                    <p class="mt-1 text-xs text-slate-500">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</p>
                </div>

                <button type="submit" data-loading-text="Mengunggah bukti..." class="w-full rounded-xl bg-teal-600 hover:bg-teal-700 px-5 py-3 text-sm font-bold text-white shadow-sm transition cursor-pointer">
                    Kirim Bukti Pembayaran
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
