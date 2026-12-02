<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', \App\Models\Setting::getValue('site_name', 'WisataKita') . ' — Pemesanan Tiket Wisata Online')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900 antialiased">
    @php
        $siteName = \App\Models\Setting::getValue('site_name', 'WisataKita');
        $siteTagline = \App\Models\Setting::getValue('site_tagline', 'Platform Pemesanan Tiket Wisata Indonesia');
    @endphp

    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-teal-600 text-white shadow-sm group-hover:bg-teal-700 transition">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 17l6-6 4 4 8-8M14 7h7v7" />
                        </svg>
                    </span>
                    <div>
                        <span class="text-lg font-extrabold tracking-tight text-slate-900">{{ $siteName }}</span>
                        <span class="hidden sm:block text-[11px] font-medium text-slate-500 -mt-1">Tiket Wisata Nusantara</span>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-600">
                    <a href="{{ route('home') }}" class="hover:text-teal-700 transition {{ request()->routeIs('home') ? 'text-teal-700' : '' }}">Beranda</a>
                    <a href="{{ route('destinations.index') }}" class="hover:text-teal-700 transition {{ request()->routeIs('destinations.*') ? 'text-teal-700' : '' }}">Destinasi Wisata</a>
                    <a href="{{ route('home') }}#kategori" class="hover:text-teal-700 transition">Kategori</a>
                    <a href="{{ route('home') }}#keunggulan" class="hover:text-teal-700 transition">Keunggulan</a>
                </nav>

                <div class="hidden md:flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-teal-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-teal-700 transition">
                            <span>Dashboard</span>
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="rounded-xl border border-slate-200 px-3.5 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="rounded-xl bg-teal-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-teal-700 transition">
                            Daftar Gratis
                        </a>
                    @endauth
                </div>

                <button type="button" onclick="document.getElementById('mobile-nav').classList.toggle('hidden')" class="md:hidden inline-flex items-center justify-center rounded-xl p-2 text-slate-600 hover:bg-slate-100">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-nav" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-3">
            <a href="{{ route('home') }}" class="block text-sm font-semibold text-slate-700 hover:text-teal-700">Beranda</a>
            <a href="{{ route('destinations.index') }}" class="block text-sm font-semibold text-slate-700 hover:text-teal-700">Destinasi Wisata</a>
            <a href="{{ route('home') }}#kategori" class="block text-sm font-semibold text-slate-700 hover:text-teal-700">Kategori</a>
            <div class="pt-3 border-t border-slate-100 flex flex-col gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="w-full text-center rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white">Dashboard Saya</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="w-full text-center rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">Masuk</a>
                    <a href="{{ route('register') }}" class="w-full text-center rounded-xl bg-teal-600 px-4 py-2 text-sm font-semibold text-white">Daftar Sekarang</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if (session('success') || session('error') || $errors->any())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                @include('components.flash-messages')
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-slate-900 text-slate-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-2.5 text-white">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-teal-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 17l6-6 4 4 8-8M14 7h7v7" />
                            </svg>
                        </span>
                        <span class="text-xl font-bold">{{ $siteName }}</span>
                    </div>
                    <p class="mt-3 text-sm text-slate-400 max-w-md leading-relaxed">
                        {{ $siteTagline }}. Pesan tiket destinasi wisata favorit Anda lebih mudah, transparan, dan dilengkapi e-tiket digital resmi.
                    </p>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-white uppercase tracking-wider">Navigasi</h4>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-teal-400 transition">Beranda</a></li>
                        <li><a href="{{ route('destinations.index') }}" class="hover:text-teal-400 transition">Jelajah Destinasi</a></li>
                        @guest
                            <li><a href="{{ route('login') }}" class="hover:text-teal-400 transition">Masuk Akun</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-teal-400 transition">Daftar Pelanggan</a></li>
                        @else
                            <li><a href="{{ route('dashboard') }}" class="hover:text-teal-400 transition">Dashboard</a></li>
                        @endguest
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-white uppercase tracking-wider">Kontak Kami</h4>
                    <ul class="mt-4 space-y-2 text-sm text-slate-400">
                        <li>Email: {{ \App\Models\Setting::getValue('contact_email', 'halo@wisatakita.id') }}</li>
                        <li>Telp: {{ \App\Models\Setting::getValue('contact_phone', '(0274) 555-0192') }}</li>
                        <li>WA: {{ \App\Models\Setting::getValue('contact_whatsapp', '0812-3456-7890') }}</li>
                        <li class="pt-1 text-xs leading-relaxed">{{ \App\Models\Setting::getValue('contact_address', 'Yogyakarta, Indonesia') }}</li>
                    </ul>
                </div>
            </div>
            <div class="mt-10 pt-6 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} {{ $siteName }}. Seluruh hak cipta dilindungi.</p>
                <p>Pembayaran Manual Terverifikasi &bull; Tiket Digital PDF Resmi</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
