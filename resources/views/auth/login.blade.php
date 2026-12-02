@extends('layouts.app')

@section('title', 'Masuk Akun — WisataKita')

@section('content')
<div class="max-w-md mx-auto px-4 py-12 sm:py-16">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="text-center">
            <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-600 text-white shadow-sm">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
                </svg>
            </span>
            <h1 class="mt-4 text-2xl font-extrabold text-slate-900">Masuk ke WisataKita</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola pemesanan tiket dan perjalanan wisata Anda</p>
        </div>

        <form action="{{ route('login.attempt') }}" method="POST" class="mt-7 space-y-5" data-loading-form>
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700">Alamat Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com"
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                <input type="password" id="password" name="password" required placeholder="••••••••"
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-teal-600 focus:ring-teal-600">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit" data-loading-text="Memeriksa akun..." class="w-full rounded-xl bg-teal-600 px-5 py-3 text-sm font-bold text-white shadow-sm hover:bg-teal-700 transition cursor-pointer">
                Masuk Sekarang
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-teal-700 hover:underline">Daftar Pelanggan Baru</a>
        </p>
    </div>
</div>
@endsection
