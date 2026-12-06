<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlackboxProductValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_input_produk_valid_berhasil_disimpan(): void
    {
        // Arrange
        $admin = User::factory()->admin()->create();
        $payload = [
            'kode_barang' => 'BRG-101',
            'nama_barang' => 'Kopi Robusta Lampung 250g',
            'harga' => 45000,
            'stok' => 20,
        ];

        // Act
        $response = $this->actingAs($admin)->post(route('products.store'), $payload);

        // Assert
        $response->assertRedirect(route('products.index'));
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('products', [
            'kode_barang' => 'BRG-101',
            'nama_barang' => 'Kopi Robusta Lampung 250g',
            'harga' => 45000,
            'stok' => 20,
        ]);
    }

    public function test_input_harga_negatif_atau_nol_ditolak_validasi(): void
    {
        // Arrange
        $admin = User::factory()->admin()->create();

        // Act — Boundary value: harga = 0
        $responseZero = $this->actingAs($admin)->post(route('products.store'), [
            'kode_barang' => 'BRG-102',
            'nama_barang' => 'Produk Harga Nol',
            'harga' => 0,
            'stok' => 5,
        ]);

        // Act — Partition invalid: harga = -5000
        $responseNegative = $this->actingAs($admin)->post(route('products.store'), [
            'kode_barang' => 'BRG-103',
            'nama_barang' => 'Produk Harga Negatif',
            'harga' => -5000,
            'stok' => 5,
        ]);

        // Assert
        $responseZero->assertSessionHasErrors(['harga']);
        $responseNegative->assertSessionHasErrors(['harga']);
        $this->assertDatabaseMissing('products', ['kode_barang' => 'BRG-102']);
        $this->assertDatabaseMissing('products', ['kode_barang' => 'BRG-103']);
    }

    public function test_input_nama_barang_kosong_mengembalikan_error_validasi(): void
    {
        // Arrange
        $admin = User::factory()->admin()->create();
        $payload = [
            'kode_barang' => 'BRG-104',
            'nama_barang' => '',
            'harga' => 15000,
            'stok' => 10,
        ];

        // Act
        $response = $this->actingAs($admin)->post(route('products.store'), $payload);

        // Assert
        $response->assertSessionHasErrors(['nama_barang']);
        $this->assertDatabaseMissing('products', ['kode_barang' => 'BRG-104']);
    }
}
