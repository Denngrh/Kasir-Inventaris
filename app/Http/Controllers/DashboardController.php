<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $startDate = today()->subDays(6)->startOfDay();
        $endDate = today()->endOfDay();

        // 1. Ringkasan seluruh transaksi di DB + 7 hari terakhir (selaras dengan tabel transactions)
        $allTimeSummary = Transaction::query()
            ->selectRaw('COUNT(*) as total_transaksi')
            ->selectRaw('COALESCE(SUM(qty), 0) as total_qty_terjual')
            ->selectRaw('COALESCE(SUM(subtotal), 0) as total_subtotal')
            ->selectRaw('COALESCE(SUM(diskon), 0) as total_diskon')
            ->selectRaw('COALESCE(SUM(pajak), 0) as total_pajak')
            ->selectRaw('COALESCE(SUM(total_bayar), 0) as total_omzet')
            ->first();

        $weekSummary = Transaction::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('COUNT(*) as total_transaksi')
            ->selectRaw('COALESCE(SUM(total_bayar), 0) as total_omzet')
            ->first();

        // 2. Ringkasan stok produk (1 query agregasi)
        $stockSummary = Product::query()
            ->selectRaw('COUNT(*) as total_sku')
            ->selectRaw('COALESCE(SUM(stok), 0) as total_stok')
            ->selectRaw('SUM(CASE WHEN stok BETWEEN 1 AND 5 THEN 1 ELSE 0 END) as stok_menipis')
            ->selectRaw('SUM(CASE WHEN stok = 0 THEN 1 ELSE 0 END) as stok_habis')
            ->first();

        $stats = [
            'total_omzet' => (float) ($allTimeSummary->total_omzet ?? 0),
            'total_subtotal' => (float) ($allTimeSummary->total_subtotal ?? 0),
            'total_diskon' => (float) ($allTimeSummary->total_diskon ?? 0),
            'total_pajak' => (float) ($allTimeSummary->total_pajak ?? 0),
            'total_transaksi' => (int) ($allTimeSummary->total_transaksi ?? 0),
            'total_qty_terjual' => (int) ($allTimeSummary->total_qty_terjual ?? 0),
            'omzet_7_hari' => (float) ($weekSummary->total_omzet ?? 0),
            'transaksi_7_hari' => (int) ($weekSummary->total_transaksi ?? 0),
            'total_sku' => (int) ($stockSummary->total_sku ?? 0),
            'total_stok' => (int) ($stockSummary->total_stok ?? 0),
            'stok_menipis' => (int) ($stockSummary->stok_menipis ?? 0),
            'stok_habis' => (int) ($stockSummary->stok_habis ?? 0),
        ];

        // 3. Data grafik harian 7 hari terakhir
        $dailyRows = Transaction::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as tanggal')
            ->selectRaw('COUNT(*) as jumlah_transaksi')
            ->selectRaw('COALESCE(SUM(total_bayar), 0) as omzet')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->get()
            ->keyBy('tanggal');

        $chartLabels = [];
        $chartRevenue = [];
        $chartCount = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $key = $date->format('Y-m-d');
            $row = $dailyRows->get($key);

            $chartLabels[] = $date->translatedFormat('d M');
            $chartRevenue[] = (float) ($row->omzet ?? 0);
            $chartCount[] = (int) ($row->jumlah_transaksi ?? 0);
        }

        // 4. Top 5 produk terlaris (langsung diagregasi dari tabel transactions, urut qty lalu omzet)
        $topProducts = Transaction::query()
            ->join('products', 'transactions.product_id', '=', 'products.id')
            ->select('products.kode_barang', 'products.nama_barang')
            ->selectRaw('COUNT(transactions.id) as total_transaksi')
            ->selectRaw('SUM(transactions.qty) as total_qty')
            ->selectRaw('SUM(transactions.total_bayar) as total_omzet')
            ->groupBy('products.id', 'products.kode_barang', 'products.nama_barang')
            ->orderByDesc('total_qty')
            ->orderByDesc('total_omzet')
            ->limit(5)
            ->get();

        // 5. Stok menipis & habis (maks 5 item)
        $lowStockProducts = Product::query()
            ->where('stok', '<=', 5)
            ->orderBy('stok')
            ->orderBy('nama_barang')
            ->limit(5)
            ->get();

        // 6. 5 transaksi terbaru
        $recentTransactions = Transaction::query()
            ->with(['user:id,name', 'product:id,kode_barang,nama_barang'])
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', [
            'stats' => $stats,
            'chartLabels' => $chartLabels,
            'chartRevenue' => $chartRevenue,
            'chartCount' => $chartCount,
            'topProducts' => $topProducts,
            'lowStockProducts' => $lowStockProducts,
            'recentTransactions' => $recentTransactions,
            'periodLabel' => Carbon::parse($startDate)->format('d M').' – '.Carbon::parse($endDate)->format('d M Y'),
        ]);
    }
}
