<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Nama lengkap</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $managedUser->name ?? '') }}"
            class="form-control @error('name') is-invalid @enderror"
            placeholder="Budi Santoso"
            required
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $managedUser->email ?? '') }}"
            class="form-control @error('email') is-invalid @enderror"
            placeholder="kasir2@pos.local"
            required
        >
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="role" class="form-label">Peran</label>
        <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
            <option value="kasir" {{ old('role', $managedUser->role ?? 'kasir') === 'kasir' ? 'selected' : '' }}>Kasir</option>
            <option value="admin" {{ old('role', $managedUser->role ?? 'kasir') === 'admin' ? 'selected' : '' }}>Admin</option>
        </select>
        @error('role')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="no_hp" class="form-label">Nomor HP</label>
        <input
            type="text"
            id="no_hp"
            name="no_hp"
            value="{{ old('no_hp', $managedUser->no_hp ?? '') }}"
            class="form-control font-mono @error('no_hp') is-invalid @enderror"
            placeholder="081234567890"
        >
        @error('no_hp')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="alamat" class="form-label">Alamat</label>
        <textarea
            id="alamat"
            name="alamat"
            rows="2"
            class="form-control @error('alamat') is-invalid @enderror"
            placeholder="Alamat tempat tinggal atau cabang"
        >{{ old('alamat', $managedUser->alamat ?? '') }}</textarea>
        @error('alamat')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="password" class="form-label">{{ isset($managedUser) ? 'Kata sandi baru (opsional)' : 'Kata sandi' }}</label>
        <input
            type="password"
            id="password"
            name="password"
            class="form-control @error('password') is-invalid @enderror"
            autocomplete="new-password"
            {{ isset($managedUser) ? '' : 'required' }}
        >
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">{{ isset($managedUser) ? 'Kosongkan jika tidak ingin mengubah kata sandi.' : 'Minimal 6 karakter.' }}</div>
    </div>

    <div class="col-md-6">
        <label for="password_confirmation" class="form-label">Konfirmasi kata sandi</label>
        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            class="form-control"
            autocomplete="new-password"
            {{ isset($managedUser) ? '' : 'required' }}
        >
    </div>
</div>
