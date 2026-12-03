@extends('layouts.app')

@section('title', 'Daftar Destinasi Wisata — WisataKita')

@section('content')
<div class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Jelajahi Destinasi Wisata</h1>
        <p class="mt-1 text-sm text-slate-600">Temukan tempat wisata impian dan pesan tiket resmi Anda secara online.</p>

        <form action="{{ route('destinations.index') }}" method="GET" class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
            <div class="lg:col-span-3">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama destinasi atau kota..."
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
            </div>
            <div class="lg:col-span-3">
                <select name="province" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-teal-600 focus:outline-none">
                    <option value="">Semua Provinsi</option>
                    @foreach ($provinces as $province)
                        <option value="{{ $province->slug }}" @selected($provinceSlug === $province->slug)>{{ $province->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-2">
                <select name="category" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-teal-600 focus:outline-none">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected($categorySlug === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-2">
                <select name="sort" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-teal-600 focus:outline-none">
                    <option value="popular" @selected($sort === 'popular')>Paling Populer</option>
                    <option value="price_asc" @selected($sort === 'price_asc')>Harga Termurah</option>
                    <option value="price_desc" @selected($sort === 'price_desc')>Harga Termahal</option>
                    <option value="newest" @selected($sort === 'newest')>Terbaru</option>
                </select>
            </div>
            <div class="lg:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-700 transition cursor-pointer">
                    Filter
                </button>
                @if ($search !== '' || $categorySlug !== '' || $provinceSlug !== '' || $location !== '')
                    <a href="{{ route('destinations.index') }}" class="rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    @if ($destinations->isEmpty())
        @include('components.empty-state', [
            'title' => 'Destinasi Tidak Ditemukan',
            'description' => 'Tidak ada destinasi wisata yang cocok dengan kata kunci atau filter Anda. Coba ubah pencarian Anda.',
            'actionUrl' => route('destinations.index'),
            'actionText' => 'Lihat Semua Destinasi',
        ])
    @else
        <p class="text-sm text-slate-500 mb-5">Menampilkan <span class="font-semibold text-slate-800">{{ $destinations->total() }}</span> destinasi wisata</p>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($destinations as $destination)
                @include('components.destination-card', ['destination' => $destination])
            @endforeach
        </div>

        <div class="mt-8">
            {{ $destinations->links() }}
        </div>
    @endif
</div>
@endsection
