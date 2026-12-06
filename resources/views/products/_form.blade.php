<div class="row g-3">
    <div class="col-md-4">
        <label for="kode_barang" class="form-label">Kode barang</label>
        <input
            type="text"
            id="kode_barang"
            name="kode_barang"
            value="{{ old('kode_barang', $product->kode_barang ?? $nextKode ?? '') }}"
            class="form-control font-mono @error('kode_barang') is-invalid @enderror"
            readonly
            required
        >
        @error('kode_barang')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">Dibuat otomatis oleh sistem.</div>
    </div>

    <div class="col-md-8">
        <label for="nama_barang" class="form-label">Nama barang</label>
        <input
            type="text"
            id="nama_barang"
            name="nama_barang"
            value="{{ old('nama_barang', $product->nama_barang ?? '') }}"
            class="form-control @error('nama_barang') is-invalid @enderror"
            placeholder="Kopi Arabika Gayo 250g"
            required
        >
        @error('nama_barang')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="harga" class="form-label">Harga satuan (Rp)</label>
        <input
            type="number"
            id="harga"
            name="harga"
            min="100"
            step="1"
            value="{{ old('harga', $product->harga ?? '') }}"
            class="form-control num @error('harga') is-invalid @enderror"
            placeholder="25000"
            required
        >
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">Minimal Rp 100, bilangan bulat.</div>
    </div>

    <div class="col-md-6">
        <label for="stok" class="form-label">Stok awal</label>
        <input
            type="number"
            id="stok"
            name="stok"
            min="0"
            step="1"
            value="{{ old('stok', $product->stok ?? 0) }}"
            class="form-control num @error('stok') is-invalid @enderror"
            required
        >
        @error('stok')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
