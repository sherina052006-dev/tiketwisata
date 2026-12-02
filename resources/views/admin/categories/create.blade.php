@extends('layouts.dashboard')

@section('title', 'Tambah Kategori Wisata')
@section('page_title', 'Tambah Kategori Wisata')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
        <h2 class="text-lg font-bold text-slate-900">Form Kategori Baru</h2>
        <a href="{{ route('admin.categories.index') }}" class="text-xs font-semibold text-slate-600 hover:text-teal-700">&larr; Kembali</a>
    </div>

    <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4" data-loading-form>
        @csrf

        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700">Nama Kategori *</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Wisata Alam"
                   class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
        </div>

        <div>
            <label for="icon" class="block text-sm font-semibold text-slate-700">Kode Ikon / Nama Ikon</label>
            <input type="text" id="icon" name="icon" value="{{ old('icon', 'map-pin') }}" placeholder="mountain, waves, spark"
                   class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
        </div>

        <div>
            <label for="description" class="block text-sm font-semibold text-slate-700">Deskripsi Singkat</label>
            <textarea id="description" name="description" rows="3"
                      class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">{{ old('description') }}</textarea>
        </div>

        <div class="flex items-center gap-2 pt-2">
            <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', true)) class="rounded border-slate-300 text-teal-600 focus:ring-teal-600">
            <label for="is_active" class="text-sm font-medium text-slate-700 cursor-pointer">Tampilkan kategori ini ke publik</label>
        </div>

        <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
            <a href="{{ route('admin.categories.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" data-loading-text="Menyimpan..." class="rounded-xl bg-teal-600 hover:bg-teal-700 px-6 py-2.5 text-sm font-bold text-white shadow-sm transition cursor-pointer">Simpan Kategori</button>
        </div>
    </form>
</div>
@endsection
