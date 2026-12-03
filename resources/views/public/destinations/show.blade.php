@extends('layouts.app')

@section('title', $destination->name . ' — WisataKita')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-5">
        <a href="{{ route('home') }}" class="hover:text-teal-700">Beranda</a>
        <span>/</span>
        <a href="{{ route('destinations.index') }}" class="hover:text-teal-700">Destinasi</a>
        <span>/</span>
        <span class="text-slate-800 font-semibold truncate">{{ $destination->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Left Content: Photos & Details -->
        <div class="lg:col-span-7 space-y-6">
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xs">
                <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
                    <img id="main-destination-img" src="{{ $destination->image_url }}" alt="{{ $destination->name }}" class="h-full w-full object-cover">
                </div>

                @if ($destination->images->isNotEmpty())
                    <div class="p-4 flex gap-3 overflow-x-auto border-t border-slate-100">
                        <button type="button" onclick="document.getElementById('main-destination-img').src='{{ $destination->image_url }}'" class="h-16 w-24 shrink-0 rounded-xl overflow-hidden border-2 border-teal-600 cursor-pointer">
                            <img src="{{ $destination->image_url }}" alt="{{ $destination->name }}" class="h-full w-full object-cover">
                        </button>
                        @foreach ($destination->images as $img)
                            <button type="button" onclick="document.getElementById('main-destination-img').src='{{ $img->image_url }}'" class="h-16 w-24 shrink-0 rounded-xl overflow-hidden border border-slate-200 hover:border-teal-600 cursor-pointer">
                                <img src="{{ $img->image_url }}" alt="{{ $destination->name }}" class="h-full w-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-800">{{ $destination->category?->name }}</span>
                        @if ($destination->province)
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800">{{ $destination->province->name }}</span>
                        @endif
                        @if ($destination->opening_hours)
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">Jam Buka: {{ $destination->opening_hours }}</span>
                        @endif
                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800">Kuota {{ number_format($destination->daily_quota) }} / hari</span>
                    </div>
                    <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $destination->name }}</h1>
                    <p class="mt-2 flex items-start gap-2 text-sm text-slate-600">
                        <svg class="h-4 w-4 text-teal-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                        </svg>
                        <span>{{ $destination->location }}{{ $destination->address ? ' — ' . $destination->address : '' }}</span>
                    </p>
                </div>

                <div class="border-t border-slate-100 pt-5">
                    <h2 class="text-lg font-bold text-slate-900">Deskripsi Destinasi</h2>
                    <div class="mt-3 text-sm text-slate-600 leading-relaxed space-y-3">
                        {!! nl2br(e($destination->description)) !!}
                    </div>
                </div>

                @if (!empty($destination->facilities))
                    <div class="border-t border-slate-100 pt-5">
                        <h2 class="text-lg font-bold text-slate-900">Fasilitas Tersedia</h2>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach ($destination->facilities as $facility)
                                <span class="inline-flex items-center gap-1.5 rounded-xl bg-slate-50 border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700">
                                    <svg class="h-3.5 w-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                    {{ $facility }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($ticketTerms)
                    <div class="border-t border-slate-100 pt-5">
                        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Ketentuan Tiket</h2>
                        <div class="mt-2 text-xs text-slate-600 leading-relaxed whitespace-pre-line">{{ $ticketTerms }}</div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Sidebar: Booking Card -->
        <div class="lg:col-span-5 lg:sticky lg:top-24">
            <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-7 shadow-sm">
                <div class="flex items-baseline justify-between border-b border-slate-100 pb-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Harga Tiket Masuk</p>
                        <p class="text-2xl sm:text-3xl font-extrabold text-teal-700 mt-0.5">{{ $destination->formatted_price }}</p>
                    </div>
                    <span class="text-xs font-medium text-slate-500">per orang</span>
                </div>

                @auth
                    @if (auth()->user()->hasRole('pelanggan'))
                        <form action="{{ route('pelanggan.bookings.store', $destination->slug) }}" method="POST" class="mt-5 space-y-4" data-loading-form>
                            @csrf

                            <div>
                                <div class="flex items-center justify-between">
                                    <label for="visit_date" class="block text-sm font-semibold text-slate-700">Tanggal Kunjungan</label>
                                    <span id="quota-badge" class="text-xs font-semibold text-teal-700">
                                        Sisa kuota: {{ number_format($remainingQuota) }} tiket
                                    </span>
                                </div>
                                <input type="date" id="visit_date" name="visit_date"
                                       value="{{ old('visit_date', $defaultDate) }}"
                                       min="{{ now()->format('Y-m-d') }}" required
                                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
                            </div>

                            <div>
                                <label for="quantity" class="block text-sm font-semibold text-slate-700">Jumlah Tiket</label>
                                <input type="number" id="quantity" name="quantity"
                                       value="{{ old('quantity', 1) }}" min="1" max="50" required
                                       class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/20 focus:outline-none">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label for="visitor_name" class="block text-xs font-semibold text-slate-700">Nama Pengunjung</label>
                                    <input type="text" id="visitor_name" name="visitor_name"
                                           value="{{ old('visitor_name', auth()->user()->name) }}" required
                                           class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-teal-600 focus:outline-none">
                                </div>
                                <div>
                                    <label for="visitor_phone" class="block text-xs font-semibold text-slate-700">No. WhatsApp</label>
                                    <input type="text" id="visitor_phone" name="visitor_phone"
                                           value="{{ old('visitor_phone', auth()->user()->phone) }}" required placeholder="0812..."
                                           class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-teal-600 focus:outline-none">
                                </div>
                            </div>

                            <div>
                                <label for="visitor_email" class="block text-xs font-semibold text-slate-700">Email Pengunjung</label>
                                <input type="email" id="visitor_email" name="visitor_email"
                                       value="{{ old('visitor_email', auth()->user()->email) }}" required
                                       class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-teal-600 focus:outline-none">
                            </div>

                            <div>
                                <label for="notes" class="block text-xs font-semibold text-slate-700">Catatan Tambahan (Opsional)</label>
                                <textarea id="notes" name="notes" rows="2" placeholder="Contoh: Rombongan keluarga"
                                          class="mt-1 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-teal-600 focus:outline-none">{{ old('notes') }}</textarea>
                            </div>

                            <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 space-y-2">
                                <div class="flex justify-between text-xs text-slate-600">
                                    <span>Harga Satuan</span>
                                    <span>{{ $destination->formatted_price }}</span>
                                </div>
                                <div class="flex justify-between text-xs text-slate-600">
                                    <span>Jumlah Tiket</span>
                                    <span id="summary-qty">1 tiket</span>
                                </div>
                                <div class="pt-2 border-t border-slate-200 flex justify-between items-center">
                                    <span class="text-sm font-bold text-slate-900">Total Pembayaran</span>
                                    <span id="summary-total" class="text-lg font-extrabold text-teal-700">{{ $destination->formatted_price }}</span>
                                </div>
                            </div>

                            <button type="submit" data-loading-text="Membuat Pemesanan..." class="w-full rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-bold text-sm px-5 py-3.5 shadow-sm transition cursor-pointer">
                                Konfirmasi & Lanjut Pembayaran
                            </button>
                        </form>
                    @else
                        <div class="mt-5 rounded-2xl bg-amber-50 border border-amber-200 p-4 text-sm text-amber-900">
                            <p class="font-semibold">Mode {{ auth()->user()->primaryRoleLabel() }}</p>
                            <p class="mt-1 text-xs">Pemesanan tiket hanya dapat dilakukan melalui akun Pelanggan.</p>
                        </div>
                    @endif
                @else
                    <div class="mt-5 space-y-4">
                        <div class="rounded-2xl bg-teal-50 border border-teal-100 p-4 text-sm text-teal-900">
                            <p class="font-bold">Ingin Memesan Tiket?</p>
                            <p class="mt-1 text-xs text-teal-800">Silakan masuk ke akun pelanggan Anda atau daftar gratis untuk melanjutkan pemesanan dan mendapatkan e-tiket QR Code.</p>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <a href="{{ route('login') }}" class="text-center rounded-xl bg-teal-600 hover:bg-teal-700 px-4 py-3 text-sm font-bold text-white transition">Masuk</a>
                            <a href="{{ route('register') }}" class="text-center rounded-xl border border-slate-300 hover:bg-slate-50 px-4 py-3 text-sm font-bold text-slate-800 transition">Daftar</a>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </div>

    @if ($relatedDestinations->isNotEmpty())
        <section class="mt-16">
            <h2 class="text-xl font-extrabold text-slate-900 mb-6">Destinasi Serupa Lainnya</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($relatedDestinations as $related)
                    @include('components.destination-card', ['destination' => $related])
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const unitPrice = {{ (int) $destination->ticket_price }};
    const qtyInput = document.getElementById('quantity');
    const dateInput = document.getElementById('visit_date');
    const summaryQty = document.getElementById('summary-qty');
    const summaryTotal = document.getElementById('summary-total');
    const quotaBadge = document.getElementById('quota-badge');

    function formatRupiah(amount) {
        return 'Rp ' + Number(amount).toLocaleString('id-ID');
    }

    function updateTotal() {
        if (!qtyInput || !summaryQty || !summaryTotal) return;
        const qty = Math.max(1, parseInt(qtyInput.value || '1', 10));
        summaryQty.textContent = qty + ' tiket';
        summaryTotal.textContent = formatRupiah(qty * unitPrice);
    }

    if (qtyInput) {
        qtyInput.addEventListener('input', updateTotal);
        updateTotal();
    }

    if (dateInput && quotaBadge) {
        dateInput.addEventListener('change', async () => {
            if (!dateInput.value) return;
            quotaBadge.textContent = 'Mengecek kuota...';
            try {
                const res = await fetch(`{{ route('destinations.quota', $destination->slug) }}?date=${encodeURIComponent(dateInput.value)}`);
                if (!res.ok) throw new Error();
                const data = await res.json();
                quotaBadge.textContent = `Sisa kuota: ${Number(data.remaining_quota).toLocaleString('id-ID')} tiket`;
            } catch {
                quotaBadge.textContent = 'Kuota tersedia';
            }
        });
    }
});
</script>
@endpush
