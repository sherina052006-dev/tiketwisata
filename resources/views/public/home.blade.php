@extends('layouts.app')

@section('title', 'WisataKita — Pesan Tiket Wisata Indonesia Mudah & Terpercaya')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden bg-slate-900 text-white">
    <div class="absolute inset-0">
        <img src="{{ asset('images/destinations/bromo.jpg') }}" alt="Panorama Wisata Indonesia" class="h-full w-full object-cover opacity-35">
        <div class="absolute inset-0 bg-gradient-to-br from-teal-950/90 via-slate-900/80 to-slate-900/95"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-2 rounded-full bg-teal-500/20 border border-teal-400/30 px-3.5 py-1 text-xs font-semibold text-teal-200">
                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                Platform Pemesanan Tiket Wisata Resmi
            </span>
            <h1 class="mt-5 text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                Jelajahi Keindahan Nusantara, <span class="text-teal-300">Pesan Tiket Tanpa Antre</span>
            </h1>
            <p class="mt-4 text-base sm:text-lg text-slate-300 leading-relaxed max-w-2xl">
                Temukan destinasi wisata terbaik di Indonesia, cek kuota harian secara langsung, bayar dengan transfer bank yang terverifikasi, dan dapatkan e-tiket digital instan.
            </p>
        </div>

        <!-- Search Box -->
        <form action="{{ route('destinations.index') }}" method="GET" class="mt-8 bg-white rounded-2xl p-3 sm:p-4 shadow-xl max-w-5xl text-slate-900">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <div class="md:col-span-4">
                    <label for="q" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 px-1">Cari Destinasi</label>
                    <input type="text" id="q" name="q" value="{{ $search }}" placeholder="Nama wisata, kota, atau daerah..."
                           class="mt-1 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
                </div>
                <div class="md:col-span-3">
                    <label for="province" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 px-1">Provinsi</label>
                    <select id="province" name="province" class="mt-1 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
                        <option value="">Semua Provinsi</option>
                        @foreach ($provinces as $province)
                            <option value="{{ $province->slug }}" @selected($provinceSlug === $province->slug)>{{ $province->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-3">
                    <label for="category" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 px-1">Kategori</label>
                    <select id="category" name="category" class="mt-1 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected($categorySlug === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2 flex items-end">
                    <button type="submit" class="w-full rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm px-5 py-2.5 shadow-sm transition cursor-pointer">
                        Cari Wisata
                    </button>
                </div>
            </div>
        </form>

        <!-- Quick Stats -->
        <div class="mt-10 grid grid-cols-3 gap-4 max-w-xl">
            <div class="rounded-2xl bg-white/10 backdrop-blur border border-white/10 px-4 py-3">
                <p class="text-2xl font-extrabold text-white">{{ number_format($stats['destinations']) }}+</p>
                <p class="text-xs text-slate-300">Destinasi Aktif</p>
            </div>
            <div class="rounded-2xl bg-white/10 backdrop-blur border border-white/10 px-4 py-3">
                <p class="text-2xl font-extrabold text-white">{{ number_format($stats['categories']) }}</p>
                <p class="text-xs text-slate-300">Kategori Pilihan</p>
            </div>
            <div class="rounded-2xl bg-white/10 backdrop-blur border border-white/10 px-4 py-3">
                <p class="text-2xl font-extrabold text-white">{{ number_format($stats['visitors']) }}+</p>
                <p class="text-xs text-slate-300">Tiket Terbit</p>
            </div>
        </div>
    </div>
</section>

<!-- Kategori Wisata -->
<section id="kategori" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-teal-700">Kategori Wisata</span>
            <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-slate-900">Pilih Pengalaman Liburanmu</h2>
        </div>
        <a href="{{ route('destinations.index') }}" class="text-sm font-semibold text-teal-700 hover:underline">Lihat semua destinasi &rarr;</a>
    </div>

    <div class="mt-6 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        @foreach ($categories as $category)
            <a href="{{ route('destinations.index', ['category' => $category->slug]) }}"
               class="group rounded-2xl border border-slate-200 bg-white p-5 hover:border-teal-300 hover:shadow-md transition">
                <div class="h-11 w-11 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center group-hover:bg-teal-600 group-hover:text-white transition">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                </div>
                <h3 class="mt-4 font-bold text-slate-900 group-hover:text-teal-700">{{ $category->name }}</h3>
                <p class="mt-1 text-xs text-slate-500">{{ $category->destinations_count }} destinasi</p>
            </a>
        @endforeach
    </div>
</section>

<!-- Destinasi Populer -->
<section id="destinasi-populer" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-teal-700">
                {{ $hasFilter ? 'Hasil Filter Destinasi' : 'Destinasi Populer' }}
            </span>
            <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-slate-900">
                {{ $hasFilter ? 'Destinasi Sesuai Pilihanmu' : 'Favorit Wisatawan' }}
            </h2>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <form action="{{ route('home') }}#destinasi-populer" method="GET" class="flex items-center gap-2">
                @if ($search !== '')
                    <input type="hidden" name="q" value="{{ $search }}">
                @endif
                @if ($categorySlug !== '')
                    <input type="hidden" name="category" value="{{ $categorySlug }}">
                @endif
                <label for="home-province-filter" class="sr-only">Filter Provinsi</label>
                <select id="home-province-filter" name="province" onchange="this.form.submit()"
                        class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 focus:border-teal-600 focus:outline-none">
                    <option value="">Semua Provinsi</option>
                    @foreach ($provinces as $province)
                        <option value="{{ $province->slug }}" @selected($provinceSlug === $province->slug)>{{ $province->name }}</option>
                    @endforeach
                </select>
                @if ($hasFilter)
                    <a href="{{ route('home') }}#destinasi-populer" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100">Reset</a>
                @endif
            </form>
            <a href="{{ route('destinations.index', array_filter(['q' => $search, 'province' => $provinceSlug, 'category' => $categorySlug])) }}" class="text-sm font-semibold text-teal-700 hover:underline">Jelajahi semua &rarr;</a>
        </div>
    </div>

    @if ($featuredDestinations->isNotEmpty())
        <div class="mt-7 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($featuredDestinations as $destination)
                @include('components.destination-card', ['destination' => $destination])
            @endforeach
        </div>
    @else
        <div class="mt-7">
            @include('components.empty-state', [
                'title' => $hasFilter ? 'Destinasi Tidak Ditemukan' : 'Belum Ada Destinasi Populer',
                'description' => $hasFilter ? 'Tidak ada destinasi wisata yang cocok dengan filter provinsi atau kata kunci pencarian Anda.' : 'Destinasi wisata akan segera tersedia.',
                'actionUrl' => $hasFilter ? route('home') : null,
                'actionText' => $hasFilter ? 'Tampilkan Semua Provinsi' : null,
            ])
        </div>
    @endif
</section>

<!-- Rekomendasi Wisata -->
@if (! $hasFilter || $recommendedDestinations->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-teal-700">Rekomendasi Pilihan</span>
            <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-slate-900">Rekomendasi Untuk Liburan Berikutnya</h2>
        </div>
    </div>

    @if ($recommendedDestinations->isNotEmpty())
        <div class="mt-7 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($recommendedDestinations as $destination)
                @include('components.destination-card', ['destination' => $destination])
            @endforeach
        </div>
    @endif
</section>
@endif

<!-- Keunggulan WisataKita -->
<section id="keunggulan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
    <div class="rounded-3xl bg-white border border-slate-200 p-8 sm:p-12 shadow-xs">
        <div class="text-center max-w-2xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-wider text-teal-700">Mengapa WisataKita?</span>
            <h2 class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900">Kemudahan Pemesanan Tiket Dari Awal Hingga Pintu Masuk</h2>
        </div>

        <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="rounded-2xl bg-slate-50 p-6 border border-slate-100">
                <div class="h-11 w-11 rounded-xl bg-teal-600 text-white flex items-center justify-center font-bold">1</div>
                <h3 class="mt-4 text-lg font-bold text-slate-900">Kuota & Harga Transparan</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">Cek ketersediaan kuota tanggal kunjungan secara akurat dengan harga tiket resmi dalam Rupiah tanpa biaya tersembunyi.</p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-6 border border-slate-100">
                <div class="h-11 w-11 rounded-xl bg-teal-600 text-white flex items-center justify-center font-bold">2</div>
                <h3 class="mt-4 text-lg font-bold text-slate-900">Pembayaran Terverifikasi</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">Transfer manual ke rekening resmi dan unggah bukti pembayaran dengan mudah. Tim kami memverifikasi dengan cepat dan aman.</p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-6 border border-slate-100">
                <div class="h-11 w-11 rounded-xl bg-teal-600 text-white flex items-center justify-center font-bold">3</div>
                <h3 class="mt-4 text-lg font-bold text-slate-900">E-Tiket Digital & PDF</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">Unduh tiket digital berformat PDF dengan kode tiket unik yang diverifikasi petugas di loket masuk tanpa cetak ribet.</p>
            </div>
        </div>
    </div>
</section>
@endsection
