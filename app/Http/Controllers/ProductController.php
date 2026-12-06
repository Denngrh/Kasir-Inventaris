<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $products = Product::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kode_barang', 'like', "%{$search}%");
            })
            ->orderBy('kode_barang')
            ->paginate(10)
            ->withQueryString();

        $summary = Product::query()
            ->selectRaw('COUNT(*) as total_sku')
            ->selectRaw('COALESCE(SUM(stok), 0) as total_stok')
            ->selectRaw('SUM(CASE WHEN stok BETWEEN 1 AND 5 THEN 1 ELSE 0 END) as stok_menipis')
            ->selectRaw('SUM(CASE WHEN stok = 0 THEN 1 ELSE 0 END) as stok_habis')
            ->first();

        $stats = [
            'total_sku' => (int) ($summary->total_sku ?? 0),
            'total_stok' => (int) ($summary->total_stok ?? 0),
            'stok_menipis' => (int) ($summary->stok_menipis ?? 0),
            'stok_habis' => (int) ($summary->stok_habis ?? 0),
        ];

        return view('products.index', compact('products', 'search', 'stats'));
    }

    public function create(): View
    {
        return view('products.create');
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        Product::create($request->validated());

        return redirect()
            ->route('products.index')
            ->with('status', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('products.edit', compact('product'));
    }

    public function update(StoreProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        return redirect()
            ->route('products.index')
            ->with('status', 'Perubahan produk berhasil disimpan.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        try {
            $product->delete();
        } catch (QueryException) {
            return redirect()
                ->route('products.index')
                ->with('error', 'Produk tidak dapat dihapus karena sudah tercatat pada transaksi.');
        }

        return redirect()
            ->route('products.index')
            ->with('status', 'Produk berhasil dihapus.');
    }
}
