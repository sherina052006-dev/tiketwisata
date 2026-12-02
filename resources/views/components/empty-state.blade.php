@props(['title' => 'Belum Ada Data', 'description' => 'Data yang Anda cari belum tersedia saat ini.', 'actionUrl' => null, 'actionText' => null])

<div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-500">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m6 4.125l2.25 2.25m0 0l2.25 2.25M12 13.875l2.25-2.25M12 13.875l-2.25 2.25M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
        </svg>
    </div>
    <h3 class="mt-4 text-base font-bold text-slate-900">{{ $title }}</h3>
    <p class="mt-1 text-sm text-slate-500 max-w-md mx-auto">{{ $description }}</p>
    @if ($actionUrl && $actionText)
        <div class="mt-5">
            <a href="{{ $actionUrl }}" class="inline-flex items-center rounded-xl bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700 transition">
                {{ $actionText }}
            </a>
        </div>
    @endif
</div>
