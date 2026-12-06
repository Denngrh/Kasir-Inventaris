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
    <div class="p-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
        <form method="GET" action="{{ route('products.index') }}" class="d-flex gap-2 flex-grow-1" style="max-width: 400px;">
            <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Cari kode atau nama barang">
            <button type="submit" class="btn btn-pos-secondary">Cari</button>
            @if ($search !== '')
                <a href="{{ route('products.index') }}" class="btn btn-pos-secondary">Reset</a>
            @endif
        </form>
        <div class="small text-secondary num-sans">
            Menampilkan {{ $products->count() }} dari {{ $products->total() }} produk
        </div>
    </div>

    <div class="table-responsive">
        <table class="table pos-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama barang</th>
                    <th class="text-end">Harga</th>
                    <th class="text-end">Stok</th>
                    <th>Status</th>
                    @if (auth()->user()->isAdmin())
                        <th class="text-end">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td class="font-mono text-secondary">{{ $product->kode_barang }}</td>
                        <td class="fw-medium">{{ $product->nama_barang }}</td>
                        <td class="text-end num">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                        <td class="text-end num">{{ number_format($product->stok, 0, ',', '.') }}</td>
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
                                    <form method="POST" action="{{ route('products.destroy', $product) }}" data-confirm="Hapus produk {{ $product->nama_barang }}?" onsubmit="return confirm(this.dataset.confirm)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-pos-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}" class="text-center py-5 text-secondary">
                            Belum ada produk yang cocok dengan pencarian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($products->hasPages())
        <div class="p-3 border-top">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
