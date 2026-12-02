@extends('layouts.dashboard')

@section('title', 'Kategori Wisata')
@section('page_title', 'Kategori Destinasi Wisata')

@section('content')
<div class="flex items-center justify-between">
    <p class="text-sm text-slate-500">Kelola kelompok kategori untuk mempermudah pencarian wisatawan.</p>
    <a href="{{ route('admin.categories.create') }}" class="rounded-xl bg-teal-600 hover:bg-teal-700 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition">
        + Tambah Kategori
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Nama Kategori</th>
                    <th class="px-5 py-3.5">Slug</th>
                    <th class="px-5 py-3.5">Ikon</th>
                    <th class="px-5 py-3.5">Jumlah Wisata</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($categories as $cat)
                    <tr>
                        <td class="px-5 py-4 font-bold text-slate-900">{{ $cat->name }}</td>
                        <td class="px-5 py-4 font-mono text-xs text-slate-600">{{ $cat->slug }}</td>
                        <td class="px-5 py-4 text-slate-700">{{ $cat->icon ?? '-' }}</td>
                        <td class="px-5 py-4 font-semibold text-teal-700">{{ $cat->destinations_count }} Destinasi</td>
                        <td class="px-5 py-4">
                            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $cat->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                {{ $cat->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.categories.edit', $cat) }}" class="rounded-lg bg-teal-600 hover:bg-teal-700 px-3 py-1.5 text-xs font-semibold text-white">Edit</a>
                            <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50 cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-slate-100">{{ $categories->links() }}</div>
</div>
@endsection
