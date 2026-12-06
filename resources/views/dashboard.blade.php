@extends('layouts.app')

@section('title', 'Dashboard — Kasir & Inventaris')

@section('content')
<div class="pos-page-header">
    <div>
        <h1 class="pos-page-title">Dashboard</h1>
        <p class="pos-page-subtitle">Ringkasan penjualan dan posisi inventaris ({{ $periodLabel }})</p>
    </div>

    <div class="d-flex gap-2">
        @if (auth()->user()->isKasir())
            <a href="{{ route('transactions.index') }}" class="btn btn-pos-primary">Buka kasir</a>
        @else
            <a href="{{ route('products.create') }}" class="btn btn-pos-primary">Tambah produk</a>
        @endif
        <a href="{{ route('products.index') }}" class="btn btn-pos-secondary">Lihat inventaris</a>
    </div>
</div>

{{-- 4 Compact Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="pos-stat-card">
            <div class="pos-stat-label">Total omzet</div>
            <div class="pos-stat-value">Rp {{ number_format($stats['total_omzet'], 0, ',', '.') }}</div>
            <div class="pos-stat-meta">Subtotal Rp {{ number_format($stats['total_subtotal'], 0, ',', '.') }} · PPN Rp {{ number_format($stats['total_pajak'], 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="pos-stat-card">
            <div class="pos-stat-label">Total transaksi</div>
            <div class="pos-stat-value">{{ number_format($stats['total_transaksi'], 0, ',', '.') }}</div>
            <div class="pos-stat-meta">{{ number_format($stats['total_qty_terjual'], 0, ',', '.') }} unit terjual · Diskon Rp {{ number_format($stats['total_diskon'], 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="pos-stat-card">
            <div class="pos-stat-label">Total unit stok</div>
            <div class="pos-stat-value">{{ number_format($stats['total_stok'], 0, ',', '.') }}</div>
            <div class="pos-stat-meta">Dari {{ number_format($stats['total_sku'], 0, ',', '.') }} SKU terdaftar</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="pos-stat-card">
            <div class="pos-stat-label">Perlu perhatian stok</div>
            <div class="pos-stat-value">{{ number_format($stats['stok_menipis'] + $stats['stok_habis'], 0, ',', '.') }}</div>
            <div class="pos-stat-meta">{{ $stats['stok_menipis'] }} menipis · {{ $stats['stok_habis'] }} habis</div>
        </div>
    </div>
</div>

{{-- Asymmetric Main Grid: 1 Main Chart (8 cols) + Ranked List (4 cols) --}}
<div class="row g-4 mb-4 align-items-stretch">
    <div class="col-lg-8">
        <div class="pos-card h-100 d-flex flex-column">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h2 class="h6 fw-medium mb-0">Tren penjualan 7 hari terakhir</h2>
                    <div class="small text-secondary">Pergerakan harian berdasarkan transaksi tersimpan</div>
                </div>
                <div class="btn-group btn-group-sm" role="group" aria-label="Pilih metrik grafik">
                    <button type="button" class="btn btn-pos-primary" id="btnMetricRevenue">Omzet (Rp)</button>
                    <button type="button" class="btn btn-pos-secondary" id="btnMetricCount">Transaksi</button>
                </div>
            </div>

            <div class="position-relative" style="height: 320px;">
                <canvas id="salesChart" aria-label="Grafik penjualan 7 hari terakhir"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="pos-card h-100 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-baseline mb-3">
                <h2 class="h6 fw-medium mb-0">Produk terlaris</h2>
                <span class="small text-secondary">Dari tabel transaksi</span>
            </div>

            @php
                $maxQty = max(1, (int) ($topProducts->max('total_qty') ?? 1));
            @endphp

            @forelse ($topProducts as $item)
                @php
                    $pct = round(($item->total_qty / $maxQty) * 100);
                @endphp
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-baseline gap-2 mb-1">
                        <div class="text-truncate">
                            <span class="fw-medium">{{ $item->nama_barang }}</span>
                            <span class="font-mono small text-secondary d-block">{{ $item->kode_barang }} · {{ $item->total_transaksi }}x transaksi</span>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <div class="num small fw-medium">{{ number_format($item->total_qty, 0, ',', '.') }} unit</div>
                            <div class="num small text-secondary">Rp {{ number_format($item->total_omzet, 0, ',', '.') }}</div>
                        </div>
                    </div>
                    <div class="pos-rank-track">
                        <div class="pos-rank-fill" style="width: {{ $pct }}%;"></div>
                    </div>
                </div>
            @empty
                <div class="my-auto text-center py-4 text-secondary small">
                    Belum ada transaksi penjualan untuk diringkas.
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Bottom Row: Recent Transactions (8 cols) + Low Stock Alert List (4 cols) --}}
<div class="row g-4 align-items-start">
    <div class="col-lg-8">
        <div class="pos-card p-0 overflow-hidden">
            <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-medium mb-0">Transaksi terbaru</h2>
                <a href="{{ route('transactions.index') }}" class="small text-decoration-none" style="color: var(--pos-accent);">Lihat semua</a>
            </div>
            <div class="table-responsive">
                <table class="table pos-table">
                    <thead>
                        <tr>
                            <th>Kode transaksi</th>
                            <th>Barang</th>
                            <th>Kasir</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Subtotal</th>
                            <th class="text-end">Diskon</th>
                            <th class="text-end">PPN 11%</th>
                            <th class="text-end">Total bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentTransactions as $trx)
                            <tr>
                                <td class="font-mono small text-secondary">{{ $trx->kode_transaksi }}</td>
                                <td>
                                    <div class="fw-medium">{{ $trx->product->nama_barang }}</div>
                                    <div class="font-mono small text-secondary">{{ $trx->product->kode_barang }}</div>
                                </td>
                                <td class="text-secondary">{{ $trx->user->name }}</td>
                                <td class="text-end num">{{ $trx->qty }}</td>
                                <td class="text-end num">Rp {{ number_format($trx->subtotal, 0, ',', '.') }}</td>
                                <td class="text-end num text-secondary">Rp {{ number_format($trx->diskon, 0, ',', '.') }}</td>
                                <td class="text-end num text-secondary">Rp {{ number_format($trx->pajak, 0, ',', '.') }}</td>
                                <td class="text-end num fw-medium">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-secondary">Belum ada transaksi tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="pos-card p-0 overflow-hidden">
            <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-medium mb-0">Stok menipis &amp; habis</h2>
                <a href="{{ route('products.index') }}" class="small text-decoration-none" style="color: var(--pos-accent);">Kelola</a>
            </div>
            <div class="p-3 px-4">
                @forelse ($lowStockProducts as $item)
                    <div class="d-flex justify-content-between align-items-center py-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                        <div class="text-truncate pe-2">
                            <div class="fw-medium text-truncate">{{ $item->nama_barang }}</div>
                            <div class="font-mono small text-secondary">{{ $item->kode_barang }}</div>
                        </div>
                        <span class="d-inline-flex align-items-center small flex-shrink-0 num">
                            <span class="status-dot {{ $item->stok === 0 ? 'status-dot-out' : 'status-dot-low' }}" aria-hidden="true"></span>
                            {{ $item->stok }} unit
                        </span>
                    </div>
                @empty
                    <div class="text-center py-4 text-secondary small">
                        Semua produk memiliki stok di atas 5 unit.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
(function () {
    const canvas = document.getElementById('salesChart');
    if (!canvas || typeof Chart === 'undefined') return;

    const labels = @json($chartLabels);
    const revenueData = @json($chartRevenue);
    const countData = @json($chartCount);
    const fmtRupiah = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });
    let currentMetric = 'revenue';
    let chart = null;

    function buildChart(mode) {
        currentMetric = mode;
        if (chart) {
            chart.destroy();
        }

        const isRevenue = mode === 'revenue';

        chart = new Chart(canvas, {
            type: isRevenue ? 'line' : 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: isRevenue ? 'Omzet (Rp)' : 'Transaksi',
                    data: isRevenue ? revenueData : countData,
                    borderColor: '#166534',
                    backgroundColor: isRevenue ? 'rgba(22, 101, 52, 0.08)' : 'rgba(22, 101, 52, 0.85)',
                    borderWidth: isRevenue ? 2 : 0,
                    borderRadius: isRevenue ? 0 : 6,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                    pointBackgroundColor: '#166534',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 1.5,
                    fill: isRevenue,
                    tension: 0.25
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#171717',
                        titleFont: { family: 'IBM Plex Sans', size: 12, weight: '500' },
                        bodyFont: { family: 'IBM Plex Mono', size: 12 },
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function (ctx) {
                                const val = ctx.parsed.y || 0;
                                return isRevenue
                                    ? 'Total bayar: Rp ' + fmtRupiah.format(Math.round(val))
                                    : val + ' transaksi';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { color: 'rgba(23, 23, 23, 0.08)' },
                        ticks: {
                            color: '#737373',
                            font: { family: 'IBM Plex Mono', size: 11 }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: { color: 'rgba(23, 23, 23, 0.06)' },
                        ticks: {
                            color: '#737373',
                            font: { family: 'IBM Plex Mono', size: 11 },
                            callback: function (value) {
                                if (isRevenue) {
                                    return 'Rp ' + fmtRupiah.format(value);
                                }
                                return Number.isInteger(value) ? value : '';
                            }
                        }
                    }
                }
            }
        });
    }

    const btnRev = document.getElementById('btnMetricRevenue');
    const btnCnt = document.getElementById('btnMetricCount');

    function setMetric(mode) {
        btnRev.className = mode === 'revenue' ? 'btn btn-pos-primary' : 'btn btn-pos-secondary';
        btnCnt.className = mode === 'count' ? 'btn btn-pos-primary' : 'btn btn-pos-secondary';
        buildChart(mode);
    }

    btnRev.addEventListener('click', function () { setMetric('revenue'); });
    btnCnt.addEventListener('click', function () { setMetric('count'); });
    buildChart('revenue');

    btnRev.addEventListener('click', function () { setMetric('revenue'); });
    btnCnt.addEventListener('click', function () { setMetric('count'); });
})();
</script>
@endpush
