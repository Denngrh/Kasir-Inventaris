@extends('layouts.app')

@section('title', 'Tambah akun — Kasir & Inventaris')

@section('content')
<div class="pos-page-header">
    <div>
        <h1 class="pos-page-title">Tambah akun</h1>
        <p class="pos-page-subtitle">Buat akun kasir atau admin baru untuk mengakses sistem</p>
    </div>
    <a href="{{ route('profile.edit') }}" class="btn btn-pos-secondary">Kembali</a>
</div>

<div class="pos-card" style="max-width: 760px;">
    <form method="POST" action="{{ route('users.store') }}" novalidate>
        @csrf
        @include('users._form')

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('profile.edit') }}" class="btn btn-pos-secondary">Batal</a>
            <button type="submit" class="btn btn-pos-primary">Simpan akun</button>
        </div>
    </form>
</div>
@endsection
