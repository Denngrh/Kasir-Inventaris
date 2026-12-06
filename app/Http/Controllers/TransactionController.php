<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\TransactionService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->orderBy('nama_barang')
            ->get();

        $transactions = Transaction::query()
            ->with(['user:id,name,role', 'product:id,kode_barang,nama_barang,harga'])
            ->latest()
            ->paginate(10);

        $todaySummary = Transaction::query()
            ->whereBetween('created_at', [today()->startOfDay(), today()->endOfDay()])
            ->selectRaw('COUNT(*) as trx_count')
            ->selectRaw('COALESCE(SUM(total_bayar), 0) as total_revenue')
            ->selectRaw('COALESCE(SUM(diskon), 0) as total_discount')
            ->first();

        $todayStats = [
            'count' => (int) ($todaySummary->trx_count ?? 0),
            'revenue' => (float) ($todaySummary->total_revenue ?? 0),
            'discount' => (float) ($todaySummary->total_discount ?? 0),
        ];

        return view('transactions.index', compact('products', 'transactions', 'todayStats'));
    }

    public function store(CheckoutRequest $request, TransactionService $service): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();

        try {
            $transaction = $service->prosesCheckout(
                userId: (int) $request->user()->id,
                productId: (int) $validated['product_id'],
                qty: (int) $validated['qty'],
                isMember: (bool) ($validated['is_member'] ?? false),
            );
        } catch (Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Transaksi berhasil diproses.',
                'data' => $transaction->load('product'),
            ], 201);
        }

        return redirect()
            ->route('transactions.index')
            ->with('status', "Transaksi {$transaction->kode_transaksi} berhasil dicatat.")
            ->with('last_transaction_id', $transaction->id);
    }
}
