@extends('layouts.dashboard')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna & Petugas')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <form action="{{ route('admin.users.index') }}" method="GET" class="flex-1 flex gap-2 max-w-xl">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, email, nomor HP..."
               class="flex-1 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
        <select name="role" class="rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
            <option value="">Semua Role</option>
            @foreach ($roles as $r)
                <option value="{{ $r->name }}" @selected($roleFilter === $r->name)>{{ ucfirst($r->name) }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-xl bg-teal-600 hover:bg-teal-700 px-4 py-2 text-sm font-semibold text-white">Cari</button>
    </form>

    <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-teal-600 hover:bg-teal-700 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
        <span>Tambah Pengguna</span>
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Pengguna</th>
                    <th class="px-5 py-3.5">Kontak</th>
                    <th class="px-5 py-3.5">Role</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5">Terdaftar</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($users as $u)
                    <tr>
                        <td class="px-5 py-4">
                            <p class="font-bold text-slate-900">{{ $u->name }}</p>
                            <p class="text-xs text-slate-500">{{ $u->email }}</p>
                        </td>
                        <td class="px-5 py-4 text-slate-700">{{ $u->phone ?? '-' }}</td>
                        <td class="px-5 py-4">
                            <span class="inline-block rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-800">
                                {{ $u->primaryRoleLabel() }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $u->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-xs text-slate-500">{{ $u->created_at->translatedFormat('d M Y') }}</td>
                        <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.users.edit', $u) }}" class="rounded-lg bg-teal-600 hover:bg-teal-700 px-3 py-1.5 text-xs font-semibold text-white">Edit</a>
                            @if ((int) $u->id !== (int) auth()->id())
                                <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus pengguna ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50 cursor-pointer">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-500">Tidak ada pengguna yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-slate-100">{{ $users->links() }}</div>
</div>
@endsection
