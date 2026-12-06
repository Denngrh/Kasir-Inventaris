<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GreyboxCheckoutIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_berhasil_menyimpan_transaksi_dan_mengurangi_stok_di_mysql(): void
    {
        // Arrange
        $kasir = User::factory()->kasir()->create();
        $product = Product::create([
            'kode_barang' => 'BRG-201',
            'nama_barang' => 'Beras Pandan Wangi 5kg',
            'harga' => 50000,
            'stok' => 10,
        ]);

        // Act
        $response = $this->actingAs($kasir)->post(route('transactions.store'), [
            'product_id' => $product->id,
            'qty' => 3,
            'is_member' => true,
        ]);

        // Assert
        $response->assertRedirect(route('transactions.index'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stok' => 7,
        ]);

        $this->assertDatabaseHas('transactions', [
            'user_id' => $kasir->id,
            'product_id' => $product->id,
            'qty' => 3,
            'subtotal' => 150000.00,
            'diskon' => 15000.00,
            'pajak' => 14850.00,
            'total_bayar' => 149850.00,
        ]);
    }

    public function test_checkout_gagal_jika_qty_melebihi_stok_dan_stok_mysql_tidak_berubah(): void
    {
        // Arrange
        $kasir = User::factory()->kasir()->create();
        $product = Product::create([
            'kode_barang' => 'BRG-202',
            'nama_barang' => 'Minyak Goreng Kelapa 2L',
            'harga' => 38000,
            'stok' => 4,
        ]);

        // Act
        $response = $this->actingAs($kasir)->post(route('transactions.store'), [
            'product_id' => $product->id,
            'qty' => 6,
            'is_member' => false,
        ]);

        // Assert
        $response->assertRedirect();
        $response->assertSessionHas('error', 'Stok barang tidak mencukupi');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stok' => 4,
        ]);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_role_kasir_ditolak_mengakses_endpoint_tambah_produk_admin(): void
    {
        // Arrange
        $kasir = User::factory()->kasir()->create();

        // Act
        $response = $this->actingAs($kasir)->post(route('products.store'), [
            'kode_barang' => 'BRG-203',
            'nama_barang' => 'Produk Ilegal Kasir',
            'harga' => 25000,
            'stok' => 10,
        ]);

        // Assert
        $response->assertForbidden();
        $this->assertDatabaseMissing('products', ['kode_barang' => 'BRG-203']);
    }
}
