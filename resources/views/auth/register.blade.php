@extends('layouts.app')

@section('title', 'Daftar Akun Pelanggan — WisataKita')

@section('content')
<div class="max-w-md mx-auto px-4 py-12 sm:py-16">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="text-center">
            <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-600 text-white shadow-sm">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
                </svg>
            </span>
            <h1 class="mt-4 text-2xl font-extrabold text-slate-900">Buat Akun Pelanggan</h1>
            <p class="mt-1 text-sm text-slate-500">Daftar gratis untuk memesan tiket wisata secara online</p>
        </div>

        <form action="{{ route('register.store') }}" method="POST" class="mt-7 space-y-4" data-loading-form>
            @csrf

            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Rina Kartika"
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700">Alamat Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
            </div>

            <div>
                <label for="phone" class="block text-sm font-semibold text-slate-700">Nomor WhatsApp / Telepon</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required placeholder="081234567890"
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                <input type="password" id="password" name="password" required placeholder="Minimal 8 karakter"
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
                <p class="mt-1 text-[11px] text-slate-500">Minimal 8 karakter, wajib mengandung huruf besar/kapital dan simbol/kode unik (contoh: <code>WisataKita@123</code>).</p>
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-slate-700">Konfirmasi Kata Sandi</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Ulangi kata sandi"
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
            </div>

            <button type="submit" data-loading-text="Mendaftarkan akun..." class="w-full rounded-xl bg-teal-600 px-5 py-3 text-sm font-bold text-white shadow-sm hover:bg-teal-700 transition cursor-pointer">
                Daftar Sekarang
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-teal-700 hover:underline">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
