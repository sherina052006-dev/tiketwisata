@extends('layouts.dashboard')

@section('title', 'Edit ' . $destination->name)
@section('page_title', 'Edit Destinasi Wisata (Admin)')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Ubah Destinasi: {{ $destination->name }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">Admin dapat mengubah informasi, status, harga tiket, kuota, dan foto destinasi wisata.</p>
        </div>
        <a href="{{ route('admin.destinations.index') }}" class="text-xs font-semibold text-slate-600 hover:text-teal-700">&larr; Kembali</a>
    </div>

    <form action="{{ route('admin.destinations.update', $destination) }}" method="POST" enctype="multipart/form-data" class="space-y-5" data-loading-form>
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label for="name" class="block text-sm font-semibold text-slate-700">Nama Destinasi Wisata *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $destination->name) }}" required
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
            </div>

            <div>
                <label for="category_id" class="block text-sm font-semibold text-slate-700">Kategori *</label>
                <select id="category_id" name="category_id" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-teal-600 focus:outline-none">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id', $destination->category_id) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="province_id" class="block text-sm font-semibold text-slate-700">Provinsi *</label>
                <select id="province_id" name="province_id" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-teal-600 focus:outline-none">
                    <option value="">-- Pilih Provinsi --</option>
                    @foreach ($provinces as $prov)
                        <option value="{{ $prov->id }}" @selected(old('province_id', $destination->province_id) == $prov->id)>{{ $prov->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="location" class="block text-sm font-semibold text-slate-700">Kota / Lokasi *</label>
                <input type="text" id="location" name="location" value="{{ old('location', $destination->location) }}" required
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
            </div>

            <div>
                <label for="opening_hours" class="block text-sm font-semibold text-slate-700">Jam Buka</label>
                <input type="text" id="opening_hours" name="opening_hours" value="{{ old('opening_hours', $destination->opening_hours) }}"
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
            </div>
        </div>

        <div>
            <label for="address" class="block text-sm font-semibold text-slate-700">Alamat Lengkap</label>
            <input type="text" id="address" name="address" value="{{ old('address', $destination->address) }}"
                   class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="ticket_price" class="block text-sm font-semibold text-slate-700">Harga Tiket Masuk (Rp) *</label>
                <input type="number" id="ticket_price" name="ticket_price" value="{{ old('ticket_price', $destination->ticket_price) }}" min="1000" required
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
            </div>

            <div>
                <label for="daily_quota" class="block text-sm font-semibold text-slate-700">Kuota Harian *</label>
                <input type="number" id="daily_quota" name="daily_quota" value="{{ old('daily_quota', $destination->daily_quota) }}" min="1" required
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
            </div>
        </div>

        <div>
            <label for="description" class="block text-sm font-semibold text-slate-700">Deskripsi Lengkap *</label>
            <textarea id="description" name="description" rows="5" required
                      class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">{{ old('description', $destination->description) }}</textarea>
        </div>

        <div>
            <label for="facilities_text" class="block text-sm font-semibold text-slate-700">Fasilitas (Pisahkan koma)</label>
            <textarea id="facilities_text" name="facilities_text" rows="2"
                      class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-teal-600 focus:outline-none">{{ old('facilities_text', implode(', ', $destination->facilities ?? [])) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="image" class="block text-sm font-semibold text-slate-700">Ganti Foto Utama</label>
                <input type="file" id="image" name="image" accept="image/*"
                       class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-teal-600 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-white">
                @if ($destination->image)
                    <img src="{{ $destination->image_url }}" alt="Preview" class="mt-2 h-16 w-24 object-cover rounded-lg border">
                @endif
            </div>

            <div>
                <label for="gallery" class="block text-sm font-semibold text-slate-700">Tambah Foto Galeri</label>
                <input type="file" id="gallery" name="gallery[]" multiple accept="image/*"
                       class="mt-1.5 w-full rounded-xl border border-slate-300 bg-slate-50 px-3 py-2 text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-slate-700 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-white">
            </div>
        </div>

        @if ($destination->images->isNotEmpty())
            <div class="pt-3 border-t border-slate-100">
                <p class="text-xs font-semibold text-slate-700 mb-2">Foto Galeri:</p>
                <div class="flex flex-wrap gap-3">
                    @foreach ($destination->images as $img)
                        <div class="relative group h-16 w-20 rounded-lg overflow-hidden border border-slate-200">
                            <img src="{{ $img->image_url }}" alt="Gallery" class="h-full w-full object-cover">
                            <button type="submit" form="del-img-{{ $img->id }}" class="absolute inset-0 bg-rose-900/70 text-white text-xs font-bold flex items-center justify-center opacity-0 group-hover:opacity-100 transition cursor-pointer">
                                Hapus
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="flex items-center gap-6 pt-2">
            <label class="flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $destination->is_active)) class="rounded border-slate-300 text-teal-600 focus:ring-teal-600">
                <span>Destinasi Aktif</span>
            </label>
            <label class="flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $destination->is_featured)) class="rounded border-slate-300 text-teal-600 focus:ring-teal-600">
                <span>Destinasi Populer (Beranda)</span>
            </label>
        </div>

        <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
            <a href="{{ route('admin.destinations.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" data-loading-text="Menyimpan..." class="rounded-xl bg-teal-600 hover:bg-teal-700 px-6 py-2.5 text-sm font-bold text-white shadow-sm transition cursor-pointer">Perbarui Destinasi</button>
        </div>
    </form>

    @foreach ($destination->images as $img)
        <form id="del-img-{{ $img->id }}" action="{{ route('admin.destinations.images.destroy', [$destination, $img]) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endforeach
</div>
@endsection
