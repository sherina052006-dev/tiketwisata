@extends('layouts.dashboard')

@section('title', 'Dashboard Administrator')
@section('page_title', 'Dashboard Administrator')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pengguna</p>
        <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ number_format($totalUsers) }}</p>
        <p class="mt-1 text-xs text-slate-500">Pelanggan, admin & petugas</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Destinasi Wisata</p>
        <p class="mt-2 text-3xl font-extrabold text-teal-700">{{ number_format($totalDestinations) }}</p>
        <p class="mt-1 text-xs text-slate-500">Wisata terdaftar di sistem</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pemesanan</p>
        <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ number_format($totalBookings) }}</p>
        <p class="mt-1 text-xs text-slate-500">Semua riwayat pesanan</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Menunggu Verifikasi</p>
        <p class="mt-2 text-3xl font-extrabold text-amber-600">{{ number_format($pendingVerifications) }}</p>
        <p class="mt-1 text-xs text-slate-500">Bukti bayar baru</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs sm:col-span-2 lg:col-span-1">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pendapatan</p>
        <p class="mt-2 text-2xl font-extrabold text-emerald-700">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        <p class="mt-1 text-xs text-slate-500">Transaksi lunas & valid</p>
    </div>
</div>

<!-- Chart Section -->
<div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
        <div>
            <h3 class="text-base font-bold text-slate-900">Grafik Aktivitas Transaksi (7 Hari Terakhir)</h3>
            <p class="text-xs text-slate-500">Tren pemesanan tiket wisata dan volume pendapatan harian</p>
        </div>
    </div>
    <div class="h-72 w-full">
        <canvas id="bookingsChart"></canvas>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Pending Payments -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-900">Pembayaran Menunggu Verifikasi</h3>
            <a href="{{ route('admin.payments.index', ['status' => 'pending_verification']) }}" class="text-xs font-semibold text-teal-700 hover:underline">Lihat semua &rarr;</a>
        </div>
        @if ($pendingPayments->isEmpty())
            <p class="text-sm text-slate-500 py-6 text-center">Semua pembayaran telah diverifikasi.</p>
        @else
            <div class="space-y-3">
                @foreach ($pendingPayments as $p)
                    <div class="rounded-xl border border-amber-200 bg-amber-50/40 p-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-mono text-xs font-bold text-slate-900">{{ $p->payment_code }} &bull; Rp {{ number_format($p->amount, 0, ',', '.') }}</p>
                            <p class="text-xs text-slate-600 truncate mt-0.5">Pengirim: {{ $p->sender_name }} ({{ $p->sender_bank }}) &bull; {{ $p->booking->destination->name }}</p>
                        </div>
                        <a href="{{ route('admin.payments.show', $p) }}" class="rounded-lg bg-teal-600 hover:bg-teal-700 px-3 py-1.5 text-xs font-bold text-white shrink-0">Verifikasi</a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Recent Bookings -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-900">Aktivitas Pemesanan Terbaru</h3>
            <a href="{{ route('admin.bookings.index') }}" class="text-xs font-semibold text-teal-700 hover:underline">Lihat semua &rarr;</a>
        </div>
        @if ($recentBookings->isEmpty())
            <p class="text-sm text-slate-500 py-6 text-center">Belum ada pemesanan.</p>
        @else
            <div class="space-y-3">
                @foreach ($recentBookings as $b)
                    <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 p-3 text-xs">
                        <div class="min-w-0">
                            <p class="font-mono font-bold text-slate-900">{{ $b->booking_code }}</p>
                            <p class="text-slate-600 truncate mt-0.5">{{ $b->visitor_name }} ({{ $b->quantity }} tiket) &bull; {{ $b->destination->name }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="inline-block rounded-full border px-2 py-0.5 text-[10px] font-bold {{ $b->statusBadgeClass() }}">
                                {{ $b->statusLabel() }}
                            </span>
                            <p class="text-[11px] font-bold text-slate-800 mt-1">{{ $b->formatted_total }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('bookingsChart');
    if (!ctx || !window.Chart) return;

    new window.Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [
                {
                    label: 'Jumlah Pemesanan',
                    data: {!! json_encode($chartBookings) !!},
                    borderColor: '#0f766e',
                    backgroundColor: 'rgba(15, 118, 110, 0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true,
                    yAxisID: 'y',
                },
                {
                    label: 'Pendapatan (Rupiah)',
                    data: {!! json_encode($chartRevenue) !!},
                    borderColor: '#0284c7',
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    borderDash: [5, 5],
                    tension: 0.3,
                    yAxisID: 'y1',
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    beginAtZero: true,
                    ticks: { precision: 0 }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    beginAtZero: true,
                    grid: { drawOnChartArea: false },
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + Number(value).toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush
