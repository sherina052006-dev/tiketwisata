@extends('layouts.dashboard')

@section('title', 'Provinsi Wisata')
@section('page_title', 'Daftar Provinsi Wisata')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
        <p class="text-sm text-slate-600">Daftar 3 provinsi resmi yang digunakan untuk pengelompokan destinasi wisata pada WisataKita.</p>
        <p class="text-xs text-slate-500 mt-0.5">Provinsi yang didukung: Jawa Timur, Jawa Tengah, dan Jawa Barat.</p>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">No</th>
                    <th class="px-5 py-3.5">Nama Provinsi</th>
                    <th class="px-5 py-3.5">Slug</th>
                    <th class="px-5 py-3.5">Jumlah Destinasi</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($provinces as $index => $province)
                    <tr>
                        <td class="px-5 py-4 text-slate-500">{{ $index + 1 }}</td>
                        <td class="px-5 py-4 font-bold text-slate-900">{{ $province->name }}</td>
                        <td class="px-5 py-4 font-mono text-xs text-slate-600">{{ $province->slug }}</td>
                        <td class="px-5 py-4 font-semibold text-teal-700">{{ $province->destinations_count }} Destinasi</td>
                        <td class="px-5 py-4">
                            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $province->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                {{ $province->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <a href="{{ route('admin.provinces.edit', $province) }}" class="rounded-lg bg-teal-600 hover:bg-teal-700 px-3 py-1.5 text-xs font-semibold text-white">Kelola / Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
