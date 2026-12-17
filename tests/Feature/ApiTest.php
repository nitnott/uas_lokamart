<?php

namespace Tests\Feature;

use App\Models\{Kategori, Pelanggan, Produk, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_tanpa_token_401_dan_pelanggan_403(): void
    {
        $this->postJson('/api/v1/products', [])->assertUnauthorized()->assertJson(['success' => false]);

        Sanctum::actingAs(User::factory()->create());
        $this->postJson('/api/v1/products', [])->assertForbidden();
    }

    public function test_admin_membuat_produk_dan_validasi_berjalan(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'admin']));
        $this->postJson('/api/v1/products', [])->assertUnprocessable();
        $this->postJson('/api/v1/products', ['kategori_id' => Kategori::factory()->create()->id, 'nama_produk' => 'Madu', 'kode_produk' => 'M-1', 'harga' => 50000, 'stok' => 3, 'status' => 'aktif'])
            ->assertCreated()->assertJsonPath('data.nama_produk', 'Madu');
    }

    public function test_checkout_api_menghitung_total_di_server(): void
    {
        $produk = Produk::factory()->create(['harga' => 15000, 'stok' => 4]);
        Sanctum::actingAs(Pelanggan::factory()->create()->user);

        $this->postJson('/api/v1/checkout', ['alamat_pengiriman' => 'Serpong', 'total_harga' => 1, 'items' => [['produk_id' => $produk->id, 'jumlah' => 2]]])
            ->assertCreated();
        $this->assertDatabaseHas('pesanan', ['total_harga' => 30000]);
        $this->assertSame(2, $produk->fresh()->stok);
    }
}
