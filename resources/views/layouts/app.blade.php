<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kasir & Inventaris')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <link href="{{ asset('css/pos.css') }}" rel="stylesheet">
</head>
<body>
<div class="pos-shell">
    {{-- Mobile top bar --}}
    <header class="pos-mobile-bar">
        <a href="{{ url('/') }}" class="d-flex align-items-center gap-2 text-decoration-none text-dark">
            <span class="pos-brand-mark" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg>
            </span>
            <span class="pos-brand-name">Kasir &amp; Inventaris</span>
        </a>
        <button class="btn btn-pos-secondary btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNav" aria-controls="mobileNav">
            Menu
        </button>
    </header>

    {{-- Desktop sidebar --}}
    <aside class="pos-sidebar" aria-label="Navigasi utama">
        <a href="{{ url('/') }}" class="pos-brand">
            <span class="pos-brand-mark" aria-hidden="true">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg>
            </span>
            <span class="pos-brand-name">Kasir &amp; Inventaris</span>
        </a>

        <div class="pos-nav-label">Operasional</div>
        <ul class="pos-nav-list">
            <li>
                <a href="{{ route('dashboard') }}" class="pos-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('transactions.index') }}" class="pos-nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                    <span>Kasir &amp; transaksi</span>
                </a>
            </li>
            <li>
                <a href="{{ route('products.index') }}" class="pos-nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
                    <span>Inventaris produk</span>
                </a>
            </li>
        </ul>

        <div class="pos-nav-label">Akun</div>
        <ul class="pos-nav-list">
            <li>
                <a href="{{ route('profile.edit') }}" class="pos-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 0 0-16 0"/></svg>
                    <span>Profil &amp; akun</span>
                </a>
            </li>
        </ul>

        @auth
        <div class="pos-sidebar-footer">
            <div class="mb-3">
                <div class="pos-user-name">{{ auth()->user()->name }}</div>
                <div class="pos-user-role">Peran: {{ ucfirst(auth()->user()->role) }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="js-logout-form">
                @csrf
                <button type="submit" class="btn btn-pos-secondary btn-sm w-100">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
        @endauth
    </aside>

    {{-- Mobile offcanvas menu --}}
    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileNav" aria-labelledby="mobileNavLabel" style="width: 264px;">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fs-6 fw-medium" id="mobileNavLabel">Kasir &amp; Inventaris</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <div class="pos-nav-label mt-0">Operasional</div>
            <ul class="pos-nav-list">
                <li>
                    <a href="{{ route('dashboard') }}" class="pos-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('transactions.index') }}" class="pos-nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>
                        <span>Kasir &amp; transaksi</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('products.index') }}" class="pos-nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
                        <span>Inventaris produk</span>
                    </a>
                </li>
            </ul>

            <div class="pos-nav-label">Akun</div>
            <ul class="pos-nav-list">
                <li>
                    <a href="{{ route('profile.edit') }}" class="pos-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 0 0-16 0"/></svg>
                        <span>Profil &amp; akun</span>
                    </a>
                </li>
            </ul>

            @auth
            <div class="pos-sidebar-footer">
                <div class="mb-3">
                    <div class="pos-user-name">{{ auth()->user()->name }}</div>
                    <div class="pos-user-role">Peran: {{ ucfirst(auth()->user()->role) }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="js-logout-form">
                    @csrf
                    <button type="submit" class="btn btn-pos-secondary btn-sm w-100">Keluar</button>
                </form>
            </div>
            @endauth
        </div>
    </div>

    {{-- Main content --}}
    <main class="pos-main">
        <div class="pos-container">
            @yield('content')
        </div>
    </main>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.1/dist/js/tom-select.complete.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
(function () {
    // 1. SweetAlert2 Flash Alerts
    @if (session('status'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: @json(session('status')),
            confirmButtonColor: '#166534',
            confirmButtonText: 'Tutup',
            timer: 3200,
            timerProgressBar: true
        });
    @endif

    @if (session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: @json(session('error')),
            confirmButtonColor: '#dc2626',
            confirmButtonText: 'Mengerti'
        });
    @endif

    @if ($errors->any())
        Swal.fire({
            icon: 'warning',
            title: 'Periksa kembali input Anda',
            text: @json($errors->first()),
            confirmButtonColor: '#166534',
            confirmButtonText: 'Perbaiki'
        });
    @endif

    // 2. SweetAlert2 Logout Validation
    document.querySelectorAll('.js-logout-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            Swal.fire({
                icon: 'question',
                title: 'Keluar dari sistem?',
                text: 'Sesi Anda akan diakhiri dan Anda perlu masuk kembali.',
                showCancelButton: true,
                confirmButtonColor: '#166534',
                cancelButtonColor: '#525252',
                confirmButtonText: 'Ya, keluar',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // 3. SweetAlert2 Delete Confirmation
    document.addEventListener('submit', function (event) {
        const form = event.target.closest('.js-confirm-delete');
        if (!form) return;

        event.preventDefault();
        const message = form.dataset.confirm || 'Data yang dihapus tidak dapat dikembalikan.';

        Swal.fire({
            icon: 'warning',
            title: 'Konfirmasi hapus',
            text: message,
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#525252',
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then(function (result) {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });

    // 4. DataTables 2 Global Initialization
    if (typeof DataTable !== 'undefined') {
        document.querySelectorAll('table.js-datatable').forEach(function (table) {
            new DataTable(table, {
                autoWidth: false,
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50],
                order: [],
                language: {
                    search: 'Cari:',
                    searchPlaceholder: 'Ketik kata kunci...',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                    infoEmpty: 'Menampilkan 0 data',
                    infoFiltered: '(disaring dari _MAX_ total data)',
                    zeroRecords: 'Tidak ada data yang cocok',
                    emptyTable: 'Belum ada data tersedia',
                    paginate: {
                        first: 'Awal',
                        last: 'Akhir',
                        next: 'Berikutnya',
                        previous: 'Sebelumnya'
                    }
                }
            });
        });
    }
})();
</script>
@stack('scripts')
</body>
</html>
