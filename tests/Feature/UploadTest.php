<?php

namespace Tests\Feature;

use App\Models\{Kategori, Produk, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_upload_gambar_divalidasi_disimpan_dan_dihapus(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $data = ['kategori_id' => Kategori::factory()->create()->id, 'nama_produk' => 'Madu', 'kode_produk' => 'M-1', 'harga' => 50000, 'stok' => 3, 'status' => 'aktif'];

        foreach ([UploadedFile::fake()->create('a.pdf', 100, 'application/pdf'), UploadedFile::fake()->image('besar.jpg')->size(3000)] as $file) {
            $this->post('/admin/produk', $data + ['gambar' => $file])->assertSessionHasErrors('gambar');
        }

        $this->post('/admin/produk', $data + ['gambar' => UploadedFile::fake()->image('madu.png')])->assertSessionHasNoErrors();
        $produk = Produk::firstOrFail();
        Storage::disk('public')->assertExists($produk->gambar);

        $this->delete("/admin/produk/{$produk->id}");
        Storage::disk('public')->assertMissing($produk->gambar);
    }
}
