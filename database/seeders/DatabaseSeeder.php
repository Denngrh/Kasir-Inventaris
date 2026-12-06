<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Services\TransactionService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@pos.local'],
            [
                'name' => 'Raka Pratama',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Merdeka No. 12, Bandung',
            ],
        );

        User::updateOrCreate(
            ['email' => 'kasir@pos.local'],
            [
                'name' => 'Nadia Putri',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'no_hp' => '081298765432',
                'alamat' => 'Jl. Diponegoro No. 45, Bandung',
            ],
        );

        $products = [
            ['kode_barang' => 'BRG-001', 'nama_barang' => 'Kopi Arabika Gayo 250g', 'harga' => 65000, 'stok' => 24],
            ['kode_barang' => 'BRG-002', 'nama_barang' => 'Beras Pandan Wangi 5kg', 'harga' => 84000, 'stok' => 18],
            ['kode_barang' => 'BRG-003', 'nama_barang' => 'Minyak Goreng Kelapa 2L', 'harga' => 38500, 'stok' => 32],
            ['kode_barang' => 'BRG-004', 'nama_barang' => 'Teh Hijau Melati 100g', 'harga' => 27000, 'stok' => 40],
            ['kode_barang' => 'BRG-005', 'nama_barang' => 'Gula Aren Organik 500g', 'harga' => 34000, 'stok' => 15],
            ['kode_barang' => 'BRG-006', 'nama_barang' => 'Susu UHT Full Cream 1L', 'harga' => 21500, 'stok' => 5],
            ['kode_barang' => 'BRG-007', 'nama_barang' => 'Madu Hutan Sumbawa 350ml', 'harga' => 115000, 'stok' => 9],
            ['kode_barang' => 'BRG-008', 'nama_barang' => 'Biskuit Gandum Utuh 220g', 'harga' => 19000, 'stok' => 0],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(
                ['kode_barang' => $item['kode_barang']],
                $item,
            );
        }

        // Isi transaksi sampel 6 hari terakhir agar grafik dashboard langsung terlihat
        if (Transaction::count() === 0) {
            $kasir = User::where('email', 'kasir@pos.local')->first();
            $service = new TransactionService;
            $samples = [
                ['kode' => 'BRG-001', 'qty' => 2, 'member' => true, 'days_ago' => 5],
                ['kode' => 'BRG-002', 'qty' => 3, 'member' => false, 'days_ago' => 4],
                ['kode' => 'BRG-003', 'qty' => 4, 'member' => true, 'days_ago' => 3],
                ['kode' => 'BRG-007', 'qty' => 2, 'member' => true, 'days_ago' => 2],
                ['kode' => 'BRG-004', 'qty' => 5, 'member' => false, 'days_ago' => 1],
                ['kode' => 'BRG-001', 'qty' => 3, 'member' => true, 'days_ago' => 0],
            ];

            foreach ($samples as $index => $sample) {
                $product = Product::where('kode_barang', $sample['kode'])->first();
                if (! $product || ! $kasir) {
                    continue;
                }

                $calc = $service->hitungTotalTransaksi($product->harga, $sample['qty'], $sample['member']);
                $timestamp = now()->subDays($sample['days_ago'])->setHour(10 + $index);

                Transaction::create([
                    'kode_transaksi' => 'TRX-'.$timestamp->format('Ymd').'-00'.($index + 1),
                    'user_id' => $kasir->id,
                    'product_id' => $product->id,
                    'qty' => $sample['qty'],
                    'subtotal' => $calc['subtotal'],
                    'diskon' => $calc['diskon'],
                    'pajak' => $calc['pajak'],
                    'total_bayar' => $calc['total_bayar'],
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]);
            }
        }
    }
}
