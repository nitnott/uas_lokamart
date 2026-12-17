<?php

namespace Tests\Feature;

use App\Models\{Kategori, Pelanggan, Produk, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TokoTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_menghitung_total_di_server_dan_mengurangi_stok(): void
    {
        $produk = Produk::factory()->create(['harga' => 20000, 'stok' => 5]);
        $this->actingAs(Pelanggan::factory()->create()->user)
            ->withSession(['keranjang' => [$produk->id => 2]])
            ->post('/checkout', ['alamat_pengiriman' => 'Ciputat', 'total_harga' => 1])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('pesanan', ['total_harga' => 40000]);
        $this->assertSame(3, $produk->fresh()->stok);
    }

    public function test_stok_kurang_membatalkan_seluruh_checkout(): void
    {
        $cukup = Produk::factory()->create(['stok' => 5]);
        $kurang = Produk::factory()->create(['stok' => 1]);
        $this->actingAs(Pelanggan::factory()->create()->user)
            ->withSession(['keranjang' => [$cukup->id => 1, $kurang->id => 2]])
            ->post('/checkout', ['alamat_pengiriman' => 'Ciputat'])
            ->assertSessionHasErrors('keranjang');

        $this->assertDatabaseCount('pesanan', 0);
        $this->assertSame(5, $cukup->fresh()->stok);
    }

    public function test_admin_bisa_membuat_dan_menghapus_produk(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->post('/admin/produk', ['kategori_id' => Kategori::factory()->create()->id, 'nama_produk' => 'Madu', 'kode_produk' => 'M-1', 'harga' => 50000, 'stok' => 3, 'status' => 'aktif'])
            ->assertSessionHasNoErrors();
        $produk = Produk::where('kode_produk', 'M-1')->firstOrFail();

        $this->delete("/admin/produk/{$produk->id}");
        $this->assertModelMissing($produk);
    }
}
