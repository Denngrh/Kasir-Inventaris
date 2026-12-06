<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Kasir &amp; Inventaris</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/pos.css') }}" rel="stylesheet">
</head>
<body>
<div class="pos-auth-page">
    <div class="pos-auth-card">
        <div class="d-flex align-items-center gap-2 mb-4">
            <span class="pos-brand-mark" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg>
            </span>
            <span class="pos-brand-name">Kasir &amp; Inventaris</span>
        </div>

        <h1 class="h5 fw-medium mb-1">Masuk ke sistem</h1>
        <p class="text-secondary small mb-4">Gunakan akun admin untuk kelola produk atau akun kasir untuk transaksi.</p>

        <form method="POST" action="{{ route('login.attempt') }}" novalidate>
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" autocomplete="email" required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Kata sandi</label>
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="current-password" required>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                <label class="form-check-label small text-secondary" for="remember">Ingat sesi di perangkat ini</label>
            </div>

            <button type="submit" class="btn btn-pos-primary w-100">Masuk</button>
        </form>

        <hr class="receipt-divider mt-4">
        <div class="small text-secondary mb-2">Akun bawaan seeder</div>
        <div class="d-grid gap-2">
            <button type="button" class="btn btn-pos-secondary btn-sm justify-content-between" onclick="fillAccount('admin@pos.local')">
                <span>Admin inventaris</span>
                <span class="font-mono text-secondary">admin@pos.local</span>
            </button>
            <button type="button" class="btn btn-pos-secondary btn-sm justify-content-between" onclick="fillAccount('kasir@pos.local')">
                <span>Kasir meja</span>
                <span class="font-mono text-secondary">kasir@pos.local</span>
            </button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function fillAccount(email) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = 'password';
}

@if ($errors->any())
Swal.fire({
    icon: 'error',
    title: 'Login gagal',
    text: @json($errors->first()),
    confirmButtonColor: '#dc2626',
    confirmButtonText: 'Coba lagi'
});
@endif
</script>
</body>
</html>
