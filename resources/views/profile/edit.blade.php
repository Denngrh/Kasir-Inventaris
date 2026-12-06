@extends('layouts.app')

@section('title', 'Profil & akun — Kasir & Inventaris')

@section('content')
<div class="pos-page-header">
    <div>
        <h1 class="pos-page-title">Profil &amp; akun</h1>
        <p class="pos-page-subtitle">
            @if ($user->isAdmin())
                Perbarui profil Anda dan kelola akun admin serta kasir
            @else
                Perbarui data profil dan kata sandi akun Anda
            @endif
        </p>
    </div>
    <div class="small text-secondary">Peran aktif: <span class="fw-medium text-dark">{{ ucfirst($user->role) }}</span></div>
</div>

<div class="pos-card mb-4" style="{{ $user->isAdmin() ? '' : 'max-width: 760px;' }}">
    <h2 class="h6 fw-medium mb-3">Update profil saya</h2>
    <form method="POST" action="{{ route('profile.update') }}" novalidate>
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-4">
                <label for="name" class="form-label">Nama lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    class="form-control @error('name') is-invalid @enderror"
                    required
                >
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="email" class="form-label">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    class="form-control @error('email') is-invalid @enderror"
                    required
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-2">
                <label for="role_display" class="form-label">Peran</label>
                <input
                    type="text"
                    id="role_display"
                    value="{{ ucfirst($user->role) }}"
                    class="form-control"
                    readonly
                >
            </div>

            <div class="col-md-2">
                <label for="no_hp" class="form-label">Nomor HP</label>
                <input
                    type="text"
                    id="no_hp"
                    name="no_hp"
                    value="{{ old('no_hp', $user->no_hp) }}"
                    class="form-control font-mono @error('no_hp') is-invalid @enderror"
                    placeholder="081234567890"
                >
                @error('no_hp')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="alamat" class="form-label">Alamat</label>
                <input
                    type="text"
                    id="alamat"
                    name="alamat"
                    value="{{ old('alamat', $user->alamat) }}"
                    class="form-control @error('alamat') is-invalid @enderror"
                    placeholder="Alamat tempat tinggal atau cabang"
                >
                @error('alamat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label for="password" class="form-label">Kata sandi baru (opsional)</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    autocomplete="new-password"
                    placeholder="Minimal 6 karakter"
                >
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-3">
                <label for="password_confirmation" class="form-label">Ulangi kata sandi</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-control"
                    autocomplete="new-password"
                >
            </div>
        </div>

        <div class="d-flex justify-content-end mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-pos-primary">Simpan profil</button>
        </div>
    </form>
</div>

@if ($user->isAdmin())
<div class="pos-card p-0 overflow-hidden">
    <div class="p-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="h6 fw-medium mb-0">Kelola profil admin &amp; kasir</h2>
            <div class="small text-secondary">Tambah, ubah, atau hapus akun pengguna sistem</div>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-pos-primary btn-sm">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
            <span>Tambah akun</span>
        </a>
    </div>

    <div class="pos-dt-wrap">
        <table class="table pos-table js-datatable w-100">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Peran</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th class="text-end" data-orderable="false">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $account)
                    <tr class="{{ $account->id === $user->id ? 'is-highlighted' : '' }}">
                        <td class="fw-medium">
                            {{ $account->name }}
                            @if ($account->id === $user->id)
                                <span class="d-block small text-secondary fw-normal">Akun aktif Anda</span>
                            @endif
                        </td>
                        <td class="font-mono small text-secondary">{{ $account->email }}</td>
                        <td>
                            <span class="d-inline-flex align-items-center small text-secondary">
                                <span class="status-dot {{ $account->role === 'admin' ? 'status-dot-ok' : 'status-dot-low' }}" aria-hidden="true"></span>
                                {{ ucfirst($account->role) }}
                            </span>
                        </td>
                        <td class="font-mono small text-secondary">{{ $account->no_hp ?: '—' }}</td>
                        <td class="small text-secondary">{{ $account->alamat ?: '—' }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('users.edit', $account) }}" class="btn btn-pos-secondary btn-sm">Ubah</a>
                                @if ($account->id !== $user->id)
                                    <form method="POST" action="{{ route('users.destroy', $account) }}" class="js-confirm-delete" data-confirm="Hapus akun {{ $account->name }} ({{ $account->email }})?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-pos-danger btn-sm">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
