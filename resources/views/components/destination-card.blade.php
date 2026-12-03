@props(['destination'])

<article class="group bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-xs hover:shadow-lg hover:border-teal-200 transition-all duration-200 flex flex-col">
    <a href="{{ route('destinations.show', $destination->slug) }}" class="relative block aspect-[16/10] overflow-hidden bg-slate-100">
        <img src="{{ $destination->image_url }}" alt="{{ $destination->name }}" class="h-full w-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/50 via-transparent to-transparent"></div>
        <div class="absolute top-3 left-3 flex items-center gap-2">
            <span class="rounded-full bg-white/95 backdrop-blur px-3 py-1 text-xs font-semibold text-teal-800 shadow-xs">
                {{ $destination->category?->name ?? 'Wisata' }}
            </span>
            @if ($destination->is_featured)
                <span class="rounded-full bg-amber-400/95 px-2.5 py-1 text-[11px] font-bold text-slate-900 shadow-xs">
                    Populer
                </span>
            @endif
        </div>
        <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-white text-xs font-medium">
            <span class="inline-flex items-center gap-1 truncate">
                <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                </svg>
                {{ $destination->location }}
            </span>
        </div>
    </a>

    <div class="p-5 flex-1 flex flex-col">
        <a href="{{ route('destinations.show', $destination->slug) }}" class="block">
            <h3 class="text-lg font-bold text-slate-900 group-hover:text-teal-700 transition line-clamp-1">
                {{ $destination->name }}
            </h3>
        </a>

        <p class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-teal-700">
            <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
            </svg>
            <span>{{ $destination->province?->name ?? $destination->location }}</span>
        </p>

        <p class="mt-2 text-sm text-slate-600 line-clamp-2 flex-1">
            {{ \Illuminate\Support\Str::limit(strip_tags($destination->description), 110) }}
        </p>

        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-medium text-slate-500 uppercase tracking-wide">Harga Tiket</p>
                <p class="text-base font-extrabold text-teal-700">{{ $destination->formatted_price }} <span class="text-xs font-normal text-slate-500">/org</span></p>
            </div>
            <a href="{{ route('destinations.show', $destination->slug) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-teal-600 px-4 py-2 text-xs font-semibold text-white hover:bg-teal-700 transition">
                <span>Lihat Detail</span>
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>
    </div>
</article>
