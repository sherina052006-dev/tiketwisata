@extends('layouts.dashboard')

@section('title', 'Role & Hak Akses')
@section('page_title', 'Role & Hak Akses Sistem')

@section('content')
<div class="grid grid-cols-1 gap-6">
    @foreach ($roles as $role)
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <span class="rounded-full bg-teal-100 text-teal-900 px-3 py-1 text-xs font-extrabold uppercase tracking-wide">
                        {{ $role->name }}
                    </span>
                    <span class="text-xs text-slate-500 ml-2">Total pengguna: <strong>{{ $role->users_count }}</strong></span>
                </div>
            </div>

            <form action="{{ route('admin.roles.update', $role) }}" method="POST" class="mt-4" data-loading-form>
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach ($permissions as $perm)
                        <label class="flex items-center gap-2.5 rounded-xl border border-slate-200 p-3 text-xs cursor-pointer hover:bg-slate-50 transition">
                            <input type="checkbox" name="permissions[]" value="{{ $perm->name }}"
                                   @checked($role->hasPermissionTo($perm->name))
                                   class="rounded border-slate-300 text-teal-600 focus:ring-teal-600">
                            <span class="font-medium text-slate-800">{{ $perm->name }}</span>
                        </label>
                    @endforeach
                </div>

                <div class="mt-4 pt-4 border-t border-slate-100 flex justify-end">
                    <button type="submit" data-loading-text="Menyimpan..." class="rounded-xl bg-teal-600 hover:bg-teal-700 px-4 py-2 text-xs font-bold text-white transition cursor-pointer">
                        Simpan Permission {{ ucfirst($role->name) }}
                    </button>
                </div>
            </form>
        </div>
    @endforeach
</div>
@endsection
