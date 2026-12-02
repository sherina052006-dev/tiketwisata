@extends('layouts.dashboard')

@section('title', 'Profil & Keamanan')
@section('page_title', 'Profil & Keamanan Akun')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <h2 class="text-lg font-bold text-slate-900">Informasi Profil</h2>
        <p class="text-sm text-slate-500 mt-1">Perbarui nama, email, nomor telepon, dan alamat Anda.</p>

        <form action="{{ route('profile.update') }}" method="POST" class="mt-5 space-y-4" data-loading-form>
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-slate-700">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700">Nomor Telepon / WhatsApp</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700">Alamat Lengkap</label>
                <textarea name="address" rows="3"
                          class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">{{ old('address', $user->address) }}</textarea>
            </div>

            <button type="submit" data-loading-text="Menyimpan..." class="rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700 transition cursor-pointer">
                Simpan Perubahan Profil
            </button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <h2 class="text-lg font-bold text-slate-900">Ubah Kata Sandi</h2>
        <p class="text-sm text-slate-500 mt-1">Gunakan kombinasi kata sandi yang kuat dan minimal 8 karakter.</p>

        <form action="{{ route('profile.password') }}" method="POST" class="mt-5 space-y-4" data-loading-form>
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-slate-700">Kata Sandi Saat Ini</label>
                <input type="password" name="current_password" required
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700">Kata Sandi Baru</label>
                <input type="password" name="password" required placeholder="Minimal 8 karakter"
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
                <p class="mt-1 text-[11px] text-slate-500">Minimal 8 karakter, wajib mengandung huruf besar (kapital) dan simbol / kode unik (contoh: @, #, $, !).</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700">Konfirmasi Kata Sandi Baru</label>
                <input type="password" name="password_confirmation" required
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
            </div>

            <button type="submit" data-loading-text="Mengubah..." class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 transition cursor-pointer">
                Perbarui Kata Sandi
            </button>
        </form>
    </div>
</div>
@endsection
