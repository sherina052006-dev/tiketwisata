@extends('layouts.dashboard')

@section('title', 'Manajemen Destinasi Wisata')
@section('page_title', 'Kelola Destinasi Wisata')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <form action="{{ route('admin.destinations.index') }}" method="GET" class="flex-1 flex flex-wrap gap-2 max-w-2xl">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau kota..."
               class="flex-1 min-w-[180px] rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
        <select name="province_id" class="rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
            <option value="">Semua Provinsi</option>
            @foreach ($provinces as $p)
                <option value="{{ $p->id }}" @selected($provinceId == $p->id)>{{ $p->name }}</option>
            @endforeach
        </select>
        <select name="category_id" class="rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected($categoryId == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-xl bg-teal-600 hover:bg-teal-700 px-4 py-2 text-sm font-semibold text-white">Filter</button>
    </form>

    <a href="{{ route('admin.destinations.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-teal-600 hover:bg-teal-700 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
        <span>Tambah Destinasi</span>
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Destinasi</th>
                    <th class="px-5 py-3.5">Provinsi</th>
                    <th class="px-5 py-3.5">Kategori</th>
                    <th class="px-5 py-3.5">Harga</th>
                    <th class="px-5 py-3.5">Kuota</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($destinations as $d)
                    <tr>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $d->image_url }}" alt="{{ $d->name }}" class="h-10 w-10 rounded-lg object-cover shrink-0">
                                <div>
                                    <p class="font-bold text-slate-900">{{ $d->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $d->location }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-slate-700">{{ $d->province?->name ?? '-' }}</td>
                        <td class="px-5 py-4 text-slate-700">{{ $d->category->name }}</td>
                        <td class="px-5 py-4 font-bold text-teal-700">{{ $d->formatted_price }}</td>
                        <td class="px-5 py-4 text-slate-700">{{ number_format($d->daily_quota) }}/hari</td>
                        <td class="px-5 py-4">
                            <div class="flex flex-col gap-1">
                                <span class="inline-block rounded-full px-2 py-0.5 text-[11px] font-semibold text-center {{ $d->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $d->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                                @if ($d->is_featured)
                                    <span class="inline-block rounded-full bg-amber-100 text-amber-800 px-2 py-0.5 text-[10px] font-bold text-center">Populer</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('destinations.show', $d->slug) }}" target="_blank" class="rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-50">Pratinjau</a>
                            <a href="{{ route('admin.destinations.edit', $d) }}" class="rounded-lg bg-teal-600 hover:bg-teal-700 px-3 py-1.5 text-xs font-semibold text-white">Edit</a>
                            <form action="{{ route('admin.destinations.destroy', $d) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus destinasi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50 cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-sm text-slate-500">Tidak ada destinasi wisata yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-slate-100">{{ $destinations->links() }}</div>
</div>
@endsection
