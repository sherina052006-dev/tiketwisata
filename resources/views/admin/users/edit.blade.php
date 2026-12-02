@extends('layouts.dashboard')

@section('title', 'Edit Pengguna ' . $user->name)
@section('page_title', 'Edit Pengguna')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
        <h2 class="text-lg font-bold text-slate-900">Ubah Data Pengguna: {{ $user->name }}</h2>
        <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-slate-600 hover:text-teal-700">&larr; Kembali</a>
    </div>

    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-4" data-loading-form>
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700">Nama Lengkap *</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                   class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700">Alamat Email *</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                   class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="phone" class="block text-sm font-semibold text-slate-700">Nomor Telepon / WA</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
            </div>

            <div>
                <label for="role" class="block text-sm font-semibold text-slate-700">Role Pengguna *</label>
                <select id="role" name="role" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-teal-600 focus:outline-none">
                    @foreach ($roles as $r)
                        <option value="{{ $r->name }}" @selected(old('role', $currentRole) === $r->name)>{{ ucfirst($r->name) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="address" class="block text-sm font-semibold text-slate-700">Alamat</label>
            <input type="text" id="address" name="address" value="{{ old('address', $user->address) }}"
                   class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-teal-600 focus:outline-none">
        </div>

        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 space-y-3">
            <div>
                <p class="text-xs font-bold text-slate-700 uppercase">Ubah Kata Sandi (Kosongkan jika tidak diubah)</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Jika diisi, minimal 8 karakter, wajib mengandung huruf kapital dan simbol/kode unik (contoh: <code>WisataKita@123</code>).</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-600">Kata Sandi Baru</label>
                    <input type="password" id="password" name="password" placeholder="Minimal 8 karakter"
                           class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-teal-600 focus:outline-none bg-white">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-600">Konfirmasi Kata Sandi</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-teal-600 focus:outline-none bg-white">
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2 pt-2">
            <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $user->is_active)) class="rounded border-slate-300 text-teal-600 focus:ring-teal-600">
            <label for="is_active" class="text-sm font-medium text-slate-700 cursor-pointer">Akun aktif</label>
        </div>

        <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
            <a href="{{ route('admin.users.index') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" data-loading-text="Menyimpan..." class="rounded-xl bg-teal-600 hover:bg-teal-700 px-6 py-2.5 text-sm font-bold text-white shadow-sm transition cursor-pointer">Perbarui Data</button>
        </div>
    </form>
</div>
@endsection
