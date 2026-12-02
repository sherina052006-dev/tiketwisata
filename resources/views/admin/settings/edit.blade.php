@extends('layouts.dashboard')

@section('title', 'Pengaturan Website & Rekening')
@section('page_title', 'Pengaturan Website & Rekening Pembayaran')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6" data-loading-form>
        @csrf
        @method('PUT')

        <div>
            <h3 class="text-base font-bold text-slate-900">Identitas Website</h3>
            <p class="text-xs text-slate-500 mt-0.5">Nama dan deskripsi yang tampil pada header, hero, dan tiket digital.</p>
            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700">Nama Website *</label>
                    <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? 'WisataKita') }}" required
                           class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700">Tagline *</label>
                    <input type="text" name="site_tagline" value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}" required
                           class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
                </div>
            </div>
        </div>

        <div class="pt-5 border-t border-slate-100">
            <h3 class="text-base font-bold text-slate-900">Kontak Resmi & Bantuan</h3>
            <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700">Email Bantuan *</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}" required
                           class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-teal-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700">Telepon *</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}" required
                           class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-teal-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700">WhatsApp *</label>
                    <input type="text" name="contact_whatsapp" value="{{ old('contact_whatsapp', $settings['contact_whatsapp'] ?? '') }}" required
                           class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-teal-600 focus:outline-none">
                </div>
                <div class="sm:col-span-3">
                    <label class="block text-sm font-semibold text-slate-700">Alamat Kantor *</label>
                    <input type="text" name="contact_address" value="{{ old('contact_address', $settings['contact_address'] ?? '') }}" required
                           class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-teal-600 focus:outline-none">
                </div>
            </div>
        </div>

        <!-- Bank Accounts Configuration -->
        <div class="pt-5 border-t border-slate-100">
            <div class="flex items-center justify-between mb-2">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Rekening Bank Pembayaran Manual</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Tercantum pada instruksi pembayaran pelanggan.</p>
                </div>
            </div>

            <div class="space-y-3 mt-3">
                @foreach ($bankAccounts as $i => $bank)
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-4 grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                        <div class="sm:col-span-4">
                            <label class="block text-xs font-semibold text-slate-600">Nama Bank</label>
                            <input type="text" name="banks[{{ $i }}][bank_name]" value="{{ $bank['bank_name'] }}" required
                                   class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs focus:border-teal-600 focus:outline-none">
                        </div>
                        <div class="sm:col-span-4">
                            <label class="block text-xs font-semibold text-slate-600">Nomor Rekening</label>
                            <input type="text" name="banks[{{ $i }}][account_number]" value="{{ $bank['account_number'] }}" required
                                   class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-mono focus:border-teal-600 focus:outline-none">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-xs font-semibold text-slate-600">Atas Nama</label>
                            <input type="text" name="banks[{{ $i }}][account_holder]" value="{{ $bank['account_holder'] }}" required
                                   class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs focus:border-teal-600 focus:outline-none">
                        </div>
                        <div class="sm:col-span-1 pt-4 text-center">
                            <label class="inline-flex items-center gap-1 text-xs cursor-pointer">
                                <input type="checkbox" name="banks[{{ $i }}][is_active]" value="1" @checked($bank['is_active'] ?? true) class="rounded border-slate-300 text-teal-600">
                                <span class="text-[11px] font-medium text-slate-600">Aktif</span>
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="pt-5 border-t border-slate-100 space-y-4">
            <div>
                <label class="block text-sm font-semibold text-slate-700">Petunjuk Pembayaran Manual *</label>
                <textarea name="payment_instructions" rows="4" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">{{ old('payment_instructions', $settings['payment_instructions'] ?? '') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700">Syarat & Ketentuan Tiket *</label>
                <textarea name="ticket_terms" rows="3" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">{{ old('ticket_terms', $settings['ticket_terms'] ?? '') }}</textarea>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-100 flex justify-end">
            <button type="submit" data-loading-text="Menyimpan..." class="rounded-xl bg-teal-600 hover:bg-teal-700 px-6 py-2.5 text-sm font-bold text-white shadow-sm transition cursor-pointer">
                Simpan Semua Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection
