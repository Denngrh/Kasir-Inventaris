@extends('layouts.app')

@section('title', 'Inventaris produk — Kasir & Inventaris')

@section('content')
<div class="pos-page-header">
    <div>
        <h1 class="pos-page-title">Inventaris produk</h1>
        <p class="pos-page-subtitle">Daftar barang, harga jual, dan posisi stok saat ini</p>
    </div>

    @if (auth()->user()->isAdmin())
        <a href="{{ route('products.create') }}" class="btn btn-pos-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
            <span>Tambah produk</span>
        </a>
    @endif
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="pos-stat-card">
            <div class="pos-stat-label">Total SKU</div>
            <div class="pos-stat-value">{{ number_format($stats['total_sku'], 0, ',', '.') }}</div>
            <div class="pos-stat-meta">Item terdaftar</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="pos-stat-card">
            <div class="pos-stat-label">Total unit stok</div>
            <div class="pos-stat-value">{{ number_format($stats['total_stok'], 0, ',', '.') }}</div>
            <div class="pos-stat-meta">Siap dijual</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="pos-stat-card">
            <div class="pos-stat-label">Stok menipis</div>
            <div class="pos-stat-value">{{ number_format($stats['stok_menipis'], 0, ',', '.') }}</div>
            <div class="pos-stat-meta">Sisa 1 sampai 5 unit</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="pos-stat-card">
            <div class="pos-stat-label">Stok habis</div>
            <div class="pos-stat-value">{{ number_format($stats['stok_habis'], 0, ',', '.') }}</div>
            <div class="pos-stat-meta">Perlu restok</div>
        </div>
    </div>
</div>

<div class="pos-card p-0 overflow-hidden">
    <div class="p-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h2 class="h6 fw-medium mb-0">Daftar produk</h2>
        <div class="d-flex flex-wrap align-items-center gap-3 small text-secondary">
            <span class="d-inline-flex align-items-center"><span class="status-dot status-dot-ok" aria-hidden="true"></span>Tersedia (&gt; 5 unit)</span>
            <span class="d-inline-flex align-items-center"><span class="status-dot status-dot-low" aria-hidden="true"></span>Menipis (1–5 unit)</span>
            <span class="d-inline-flex align-items-center"><span class="status-dot status-dot-out" aria-hidden="true"></span>Habis (0 unit)</span>
        </div>
    </div>
    <div class="pos-dt-wrap">
        <table class="table pos-table js-datatable w-100">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama barang</th>
                        <th class="text-end">Harga</th>
                        <th class="text-end">Stok</th>
                        <th>Status</th>
                        @if (auth()->user()->isAdmin())
                            <th class="text-end" data-orderable="false">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td class="font-mono text-secondary">{{ $product->kode_barang }}</td>
                            <td class="fw-medium">{{ $product->nama_barang }}</td>
                            <td class="text-end num" data-order="{{ $product->harga }}">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                            <td class="text-end num" data-order="{{ $product->stok }}">{{ number_format($product->stok, 0, ',', '.') }}</td>
                            <td>
                                @if ($product->stok === 0)
                                    <span class="d-inline-flex align-items-center text-secondary small">
                                        <span class="status-dot status-dot-out" aria-hidden="true"></span>Habis
                                    </span>
                                @elseif ($product->stok <= 5)
                                    <span class="d-inline-flex align-items-center text-secondary small">
                                        <span class="status-dot status-dot-low" aria-hidden="true"></span>Menipis
                                    </span>
                                @else
                                    <span class="d-inline-flex align-items-center text-secondary small">
                                        <span class="status-dot status-dot-ok" aria-hidden="true"></span>Tersedia
                                    </span>
                                @endif
                            </td>
                            @if (auth()->user()->isAdmin())
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('products.edit', $product) }}" class="btn btn-pos-secondary btn-sm">Ubah</a>
                                        <form method="POST" action="{{ route('products.destroy', $product) }}" class="js-confirm-delete" data-confirm="Hapus produk {{ $product->nama_barang }} ({{ $product->kode_barang }})?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-pos-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
