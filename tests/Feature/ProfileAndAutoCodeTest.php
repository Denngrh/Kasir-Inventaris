<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileAndAutoCodeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dan_kasir_dapat_memperbarui_profil_dan_tersimpan_di_tabel_users(): void
    {
        // Arrange
        $kasir = User::factory()->kasir()->create([
            'name' => 'Kasir Lama',
            'email' => 'kasir.lama@pos.local',
        ]);

        // Act
        $response = $this->actingAs($kasir)->put(route('profile.update'), [
            'name' => 'Kasir Baru',
            'email' => 'kasir.baru@pos.local',
            'no_hp' => '081234500001',
            'alamat' => 'Jl. Asia Afrika No. 10, Bandung',
            'role' => 'admin', // tidak boleh bisa eskalasi role
        ]);

        // Assert
        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHas('status', 'Profil berhasil diperbarui.');
        $this->assertDatabaseHas('users', [
            'id' => $kasir->id,
            'name' => 'Kasir Baru',
            'email' => 'kasir.baru@pos.local',
            'no_hp' => '081234500001',
            'alamat' => 'Jl. Asia Afrika No. 10, Bandung',
            'role' => 'kasir',
        ]);
    }

    public function test_kode_barang_otomatis_dihasilkan_saat_tambah_produk(): void
    {
        // Arrange
        $admin = User::factory()->admin()->create();
        Product::create([
            'kode_barang' => 'BRG-005',
            'nama_barang' => 'Produk Awal',
            'harga' => 15000,
            'stok' => 10,
        ]);

        // Act — halaman create menampilkan kode otomatis readonly
        $createPage = $this->actingAs($admin)->get(route('products.create'));
        $createPage->assertOk();
        $createPage->assertSee('value="BRG-006"', false);
        $createPage->assertSee('readonly', false);

        // Act — submit tanpa kode_barang tetap otomatis terisi BRG-006
        $storeResponse = $this->actingAs($admin)->post(route('products.store'), [
            'nama_barang' => 'Produk Kode Otomatis',
            'harga' => 22000,
            'stok' => 8,
        ]);

        // Assert
        $storeResponse->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'kode_barang' => 'BRG-006',
            'nama_barang' => 'Produk Kode Otomatis',
        ]);
    }

    public function test_admin_dapat_crud_akun_kasir_dan_kasir_ditolak_403(): void
    {
        // Arrange
        $admin = User::factory()->admin()->create();
        $kasir = User::factory()->kasir()->create();

        // Kasir tidak melihat tabel kelola akun di /profile & ditolak CRUD /users
        $kasirProfile = $this->actingAs($kasir)->get(route('profile.edit'));
        $kasirProfile->assertOk();
        $kasirProfile->assertDontSee('Kelola profil admin');
        $this->actingAs($kasir)->get(route('users.create'))->assertForbidden();
        $this->actingAs($kasir)->post(route('users.store'), [])->assertForbidden();

        // Admin melihat tabel kelola akun dan dapat menambah, mengubah, menghapus akun kasir
        $this->actingAs($admin)->get(route('profile.edit'))->assertSee('Kelola profil admin');

        $createRes = $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Kasir Shift Sore',
            'email' => 'sore@pos.local',
            'role' => 'kasir',
            'no_hp' => '081300001111',
            'alamat' => 'Jl. Braga No. 8',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $createRes->assertRedirect(route('profile.edit'));
        $created = User::where('email', 'sore@pos.local')->firstOrFail();

        $updateRes = $this->actingAs($admin)->put(route('users.update', $created), [
            'name' => 'Kasir Shift Malam',
            'email' => 'sore@pos.local',
            'role' => 'kasir',
            'no_hp' => '081300002222',
            'alamat' => 'Jl. Braga No. 9',
        ]);
        $updateRes->assertRedirect(route('profile.edit'));
        $this->assertDatabaseHas('users', [
            'id' => $created->id,
            'name' => 'Kasir Shift Malam',
            'no_hp' => '081300002222',
        ]);

        $deleteRes = $this->actingAs($admin)->delete(route('users.destroy', $created));
        $deleteRes->assertRedirect(route('profile.edit'));
        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }

    public function test_login_mengarahkan_ke_dashboard_dan_grafik_tampil(): void
    {
        // Arrange
        $admin = User::factory()->admin()->create([
            'email' => 'dash.admin@pos.local',
            'password' => 'password',
        ]);

        // Act
        $loginRes = $this->post(route('login.attempt'), [
            'email' => 'dash.admin@pos.local',
            'password' => 'password',
        ]);

        // Assert
        $loginRes->assertRedirect(route('dashboard'));
        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Tren penjualan 7 hari terakhir')
            ->assertSee('salesChart');
    }
}
