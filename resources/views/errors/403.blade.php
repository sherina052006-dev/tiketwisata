@extends('layouts.app')

@section('title', 'Akses Ditolak (403) — WisataKita')

@section('content')
<div class="max-w-xl mx-auto px-4 py-20 text-center">
    <div class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-rose-50 text-rose-700 text-2xl font-extrabold">403</div>
    <h1 class="mt-6 text-2xl font-extrabold text-slate-900">Akses Ditolak</h1>
    <p class="mt-2 text-sm text-slate-600">Anda tidak memiliki izin untuk mengakses halaman atau data ini.</p>
    <div class="mt-6 flex items-center justify-center gap-3">
        @auth
            <a href="{{ route('dashboard') }}" class="rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700 transition">Kembali ke Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700 transition">Masuk Akun</a>
        @endauth
    </div>
</div>
@endsection
