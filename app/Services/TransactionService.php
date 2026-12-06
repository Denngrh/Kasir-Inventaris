<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Transaction;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class TransactionService
{
    /**
     * Hitung subtotal, diskon, pajak PPN 11%, dan total bayar.
     *
     * @return array{subtotal: float, diskon: float, pajak: float, total_bayar: float}
     */
    public function hitungTotalTransaksi(int $harga, int $qty, bool $isMember): array
    {
        if ($harga < 0 || $qty <= 0) {
            throw new InvalidArgumentException('Harga tidak boleh negatif dan jumlah beli minimal 1.');
        }

        $subtotal = $harga * $qty;

        if ($isMember === true && $subtotal >= 100000) {
            $diskon = $subtotal * 0.10;
        } elseif ($isMember === false && $subtotal >= 200000) {
            $diskon = $subtotal * 0.05;
        } else {
            $diskon = 0.0;
        }

        $setelahDiskon = $subtotal - $diskon;
        $pajak = round($setelahDiskon * 0.11, 2);
        $totalBayar = round($setelahDiskon + $pajak, 2);

        return [
            'subtotal' => (float) $subtotal,
            'diskon' => round($diskon, 2),
            'pajak' => $pajak,
            'total_bayar' => $totalBayar,
        ];
    }

    /**
     * Proses checkout secara atomik: kunci baris produk, cek stok, kurangi stok, simpan transaksi.
     *
     * @throws Exception
     */
    public function prosesCheckout(int $userId, int $productId, int $qty, bool $isMember): Transaction
    {
        if ($qty <= 0) {
            throw new InvalidArgumentException('Jumlah beli minimal 1.');
        }

        return DB::transaction(function () use ($userId, $productId, $qty, $isMember): Transaction {
            /** @var Product $product */
            $product = Product::query()->lockForUpdate()->findOrFail($productId);

            if ($product->stok < $qty) {
                throw new Exception('Stok barang tidak mencukupi');
            }

            $kalkulasi = $this->hitungTotalTransaksi($product->harga, $qty, $isMember);

            $product->decrement('stok', $qty);

            return Transaction::create([
                'kode_transaksi' => 'TRX-'.now()->format('YmdHis').'-'.strtoupper(Str::random(4)),
                'user_id' => $userId,
                'product_id' => $product->id,
                'qty' => $qty,
                'subtotal' => $kalkulasi['subtotal'],
                'diskon' => $kalkulasi['diskon'],
                'pajak' => $kalkulasi['pajak'],
                'total_bayar' => $kalkulasi['total_bayar'],
            ]);
        });
    }
}
