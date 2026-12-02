@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan (404) — WisataKita')

@section('content')
<div class="max-w-xl mx-auto px-4 py-20 text-center">
    <div class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-teal-50 text-teal-700 text-2xl font-extrabold">404</div>
    <h1 class="mt-6 text-2xl font-extrabold text-slate-900">Halaman Tidak Ditemukan</h1>
    <p class="mt-2 text-sm text-slate-600">Maaf, halaman atau destinasi yang Anda cari tidak tersedia atau telah dipindahkan.</p>
    <div class="mt-6 flex items-center justify-center gap-3">
        <a href="{{ route('home') }}" class="rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-700 transition">Kembali ke Beranda</a>
        <a href="{{ route('destinations.index') }}" class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Jelajah Wisata</a>
    </div>
</div>
@endsection
