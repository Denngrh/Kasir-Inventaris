@extends('layouts.app')

@section('title', 'Tambah produk — Kasir & Inventaris')

@section('content')
<div class="pos-page-header">
    <div>
        <h1 class="pos-page-title">Tambah produk</h1>
        <p class="pos-page-subtitle">Masukkan detail barang baru ke katalog inventaris</p>
    </div>
    <a href="{{ route('products.index') }}" class="btn btn-pos-secondary">Kembali</a>
</div>

<div class="pos-card" style="max-width: 720px;">
    <form method="POST" action="{{ route('products.store') }}" novalidate>
        @csrf
        @include('products._form', ['nextKode' => $nextKode])

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('products.index') }}" class="btn btn-pos-secondary">Batal</a>
            <button type="submit" class="btn btn-pos-primary">Simpan produk</button>
        </div>
    </form>
</div>
@endsection
