@extends('layouts.app')

@section('title', 'Kasir & transaksi — Kasir & Inventaris')

@section('content')
<div class="pos-page-header">
    <div>
        <h1 class="pos-page-title">Kasir &amp; transaksi</h1>
        <p class="pos-page-subtitle">Hitung pembayaran dengan aturan diskon otomatis dan PPN 11%</p>
    </div>
    <div class="small text-secondary font-mono">{{ now()->format('d M Y') }}</div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="pos-stat-card">
            <div class="pos-stat-label">Transaksi hari ini</div>
            <div class="pos-stat-value">{{ number_format($todayStats['count'], 0, ',', '.') }}</div>
            <div class="pos-stat-meta">Struk tercatat</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="pos-stat-card">
            <div class="pos-stat-label">Omzet hari ini</div>
            <div class="pos-stat-value">Rp {{ number_format($todayStats['revenue'], 0, ',', '.') }}</div>
            <div class="pos-stat-meta">Termasuk PPN 11%</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="pos-stat-card">
            <div class="pos-stat-label">Total diskon hari ini</div>
            <div class="pos-stat-value">Rp {{ number_format($todayStats['discount'], 0, ',', '.') }}</div>
            <div class="pos-stat-meta">Member 10% dan non-member 5%</div>
        </div>
    </div>
</div>

@if (auth()->user()->isKasir())
<div class="row g-4 mb-4 align-items-start">
    <div class="col-lg-7">
        <div class="pos-card">
            <h2 class="h6 fw-medium mb-3">Input checkout baru</h2>
            <form method="POST" action="{{ route('transactions.store') }}" id="checkoutForm" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="product_id" class="form-label">Pilih barang</label>
                    <select id="product_id" name="product_id" class="form-select @error('product_id') is-invalid @enderror" placeholder="Ketik kode atau nama barang..." required>
                        <option value="">Ketik kode atau nama barang...</option>
                        @foreach ($products as $product)
                            <option
                                value="{{ $product->id }}"
                                data-kode="{{ $product->kode_barang }}"
                                data-nama="{{ $product->nama_barang }}"
                                data-harga="{{ $product->harga }}"
                                data-stok="{{ $product->stok }}"
                                {{ (string) old('product_id') === (string) $product->id ? 'selected' : '' }}
                                {{ $product->stok === 0 ? 'disabled' : '' }}
                            >
                                {{ $product->kode_barang }} — {{ $product->nama_barang }} (Rp {{ number_format($product->harga, 0, ',', '.') }} | Stok: {{ $product->stok }})
                            </option>
                        @endforeach
                    </select>
                    @error('product_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-sm-5">
                        <label for="qty" class="form-label">Jumlah beli</label>
                        <input
                            type="number"
                            id="qty"
                            name="qty"
                            min="1"
                            step="1"
                            value="{{ old('qty', 1) }}"
                            class="form-control num @error('qty') is-invalid @enderror"
                            required
                        >
                        @error('qty')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-sm-7 d-flex align-items-end">
                        <div class="form-check pb-2">
                            <input type="hidden" name="is_member" value="0">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                value="1"
                                id="is_member"
                                name="is_member"
                                {{ old('is_member') ? 'checked' : '' }}
                            >
                            <label class="form-check-label" for="is_member">
                                Pembeli adalah member
                                <span class="d-block small text-secondary">Diskon 10% untuk subtotal Rp 100.000 ke atas</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <span class="small text-secondary" id="stockHint">Stok berkurang otomatis saat checkout disimpan</span>
                    <button type="submit" class="btn btn-pos-primary">Catat transaksi</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="receipt-card" aria-live="polite">
            <div class="d-flex justify-content-between align-items-baseline mb-1">
                <span class="fw-medium">Pratinjau struk</span>
                <span class="font-mono small text-secondary" id="previewSku">Belum dipilih</span>
            </div>
            <div class="small text-secondary mb-3" id="previewItem">Pilih produk untuk melihat rincian harga</div>

            <hr class="receipt-divider">

            <div class="receipt-row">
                <span>Subtotal</span>
                <span class="num" id="previewSubtotal">Rp 0</span>
            </div>
            <div class="receipt-row">
                <span id="previewDiscountLabel">Diskon (0%)</span>
                <span class="num" id="previewDiscount">- Rp 0</span>
            </div>
            <div class="receipt-row">
                <span>PPN 11%</span>
                <span class="num" id="previewTax">Rp 0</span>
            </div>

            <hr class="receipt-divider">

            <div class="receipt-row receipt-row-total">
                <span>Total bayar</span>
                <span class="num" id="previewTotal" style="color: var(--pos-accent);">Rp 0</span>
            </div>
        </div>
    </div>
</div>
@else
<div class="pos-card mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <div class="fw-medium">Mode baca riwayat transaksi</div>
            <div class="small text-secondary">Pemrosesan checkout hanya tersedia untuk akun dengan peran kasir.</div>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-pos-secondary btn-sm">Kelola inventaris</a>
    </div>
</div>
@endif

<div class="pos-card p-0 overflow-hidden">
    <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <h2 class="h6 fw-medium mb-0">Riwayat transaksi terbaru</h2>
        <span class="small text-secondary num-sans">{{ $transactions->count() }} transaksi</span>
    </div>

    <div class="pos-dt-wrap">
        <table class="table pos-table js-datatable w-100">
                <thead>
                    <tr>
                        <th>Kode transaksi</th>
                        <th>Barang</th>
                        <th>Kasir</th>
                        <th class="text-end">Qty</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-end">Diskon</th>
                        <th class="text-end">PPN 11%</th>
                        <th class="text-end">Total bayar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transactions as $trx)
                        <tr class="{{ session('last_transaction_id') === $trx->id ? 'is-highlighted' : '' }}">
                            <td class="font-mono small text-secondary">{{ $trx->kode_transaksi }}</td>
                            <td>
                                <div class="fw-medium">{{ $trx->product->nama_barang }}</div>
                                <div class="font-mono small text-secondary">{{ $trx->product->kode_barang }}</div>
                            </td>
                            <td class="text-secondary">{{ $trx->user->name }}</td>
                            <td class="text-end num" data-order="{{ $trx->qty }}">{{ $trx->qty }}</td>
                            <td class="text-end num" data-order="{{ $trx->subtotal }}">Rp {{ number_format($trx->subtotal, 0, ',', '.') }}</td>
                            <td class="text-end num text-secondary" data-order="{{ $trx->diskon }}">Rp {{ number_format($trx->diskon, 0, ',', '.') }}</td>
                            <td class="text-end num text-secondary" data-order="{{ $trx->pajak }}">Rp {{ number_format($trx->pajak, 0, ',', '.') }}</td>
                            <td class="text-end num fw-medium" data-order="{{ $trx->total_bayar }}">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const productSelect = document.getElementById('product_id');
    const qtyInput = document.getElementById('qty');
    const memberInput = document.getElementById('is_member');

    if (!productSelect || !qtyInput || !memberInput) return;

    // Peta data produk agar tetap akurat saat menggunakan Tom Select
    const productMap = {};
    Array.from(productSelect.options).forEach(function (opt) {
        if (!opt.value) return;
        productMap[opt.value] = {
            kode: opt.dataset.kode || '',
            nama: opt.dataset.nama || '',
            harga: Number(opt.dataset.harga || 0),
            stok: Number(opt.dataset.stok || 0)
        };
    });

    if (typeof TomSelect !== 'undefined') {
        new TomSelect(productSelect, {
            create: false,
            allowEmptyOption: true,
            maxOptions: 500,
            placeholder: 'Ketik kode atau nama barang...',
            render: {
                no_results: function () {
                    return '<div class="no-results p-2 text-secondary small">Barang tidak ditemukan</div>';
                }
            }
        });
    }

    const fmt = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });
    const rupiah = (n) => 'Rp ' + fmt.format(Math.round(n));

    function updatePreview() {
        const selected = productMap[productSelect.value] || null;
        const harga = selected ? selected.harga : 0;
        const stok = selected ? selected.stok : 0;
        const kode = selected ? selected.kode : 'Belum dipilih';
        const nama = selected ? selected.nama : 'Pilih produk untuk melihat rincian harga';
        const qty = Math.max(0, parseInt(qtyInput.value || '0', 10));
        const isMember = memberInput.checked;

        document.getElementById('previewSku').textContent = kode;
        document.getElementById('previewItem').textContent = harga > 0
            ? `${nama} (${qty} x ${rupiah(harga)})`
            : nama;

        const stockHint = document.getElementById('stockHint');
        if (harga > 0 && qty > stok) {
            stockHint.textContent = `Jumlah melebihi stok tersedia (${stok} unit)`;
            stockHint.style.color = '#dc2626';
        } else if (harga > 0) {
            stockHint.textContent = `Stok tersedia: ${stok} unit`;
            stockHint.style.color = '';
        } else {
            stockHint.textContent = 'Stok berkurang otomatis saat checkout disimpan';
            stockHint.style.color = '';
        }

        const subtotal = harga * qty;
        let diskonRate = 0;
        if (isMember && subtotal >= 100000) {
            diskonRate = 0.10;
        } else if (!isMember && subtotal >= 200000) {
            diskonRate = 0.05;
        }

        const diskon = subtotal * diskonRate;
        const setelahDiskon = subtotal - diskon;
        const pajak = Math.round(setelahDiskon * 0.11 * 100) / 100;
        const total = Math.round((setelahDiskon + pajak) * 100) / 100;

        document.getElementById('previewSubtotal').textContent = rupiah(subtotal);
        document.getElementById('previewDiscountLabel').textContent = `Diskon (${Math.round(diskonRate * 100)}%)`;
        document.getElementById('previewDiscount').textContent = '- ' + rupiah(diskon);
        document.getElementById('previewTax').textContent = rupiah(pajak);
        document.getElementById('previewTotal').textContent = rupiah(total);
    }

    productSelect.addEventListener('change', updatePreview);
    qtyInput.addEventListener('input', updatePreview);
    memberInput.addEventListener('change', updatePreview);
    updatePreview();
})();
</script>
@endpush
