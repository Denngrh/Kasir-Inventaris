@extends('layouts.app')

@section('title', 'Ubah produk — Kasir & Inventaris')

@section('content')
<div class="pos-page-header">
    <div>
        <h1 class="pos-page-title">Ubah produk</h1>
        <p class="pos-page-subtitle">Perbarui informasi dan stok untuk <span class="font-mono">{{ $product->kode_barang }}</span></p>
    </div>
    <a href="{{ route('products.index') }}" class="btn btn-pos-secondary">Kembali</a>
</div>

<div class="pos-card" style="max-width: 720px;">
    <form method="POST" action="{{ route('products.update', $product) }}" novalidate>
        @csrf
        @method('PUT')
        @include('products._form', ['product' => $product])

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('products.index') }}" class="btn btn-pos-secondary">Batal</a>
            <button type="submit" class="btn btn-pos-primary">Simpan perubahan</button>
        </div>
    </form>
</div>
@endsection
