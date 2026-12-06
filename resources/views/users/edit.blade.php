@extends('layouts.app')

@section('title', 'Ubah akun — Kasir & Inventaris')

@section('content')
<div class="pos-page-header">
    <div>
        <h1 class="pos-page-title">Ubah akun</h1>
        <p class="pos-page-subtitle">Perbarui profil dan peran untuk {{ $user->name }}</p>
    </div>
    <a href="{{ route('profile.edit') }}" class="btn btn-pos-secondary">Kembali</a>
</div>

<div class="pos-card" style="max-width: 760px;">
    <form method="POST" action="{{ route('users.update', $user) }}" novalidate>
        @csrf
        @method('PUT')
        @include('users._form', ['managedUser' => $user])

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('profile.edit') }}" class="btn btn-pos-secondary">Batal</a>
            <button type="submit" class="btn btn-pos-primary">Simpan perubahan</button>
        </div>
    </form>
</div>
@endsection
