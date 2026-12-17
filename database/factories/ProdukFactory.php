<?php

namespace Database\Factories;

use App\Models\{DetailPesanan, Kategori, Pelanggan, Pesanan, Produk, User};
use Illuminate\Database\Eloquent\Factories\Factory;

class ProdukFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kategori_id' => Kategori::factory(),
            'nama_produk' => 'Produk '.fake()->word(),
            'kode_produk' => fake()->unique()->bothify('PRD-#####'),
            'deskripsi' => fake()->sentence(),
            'harga' => fake()->numberBetween(5, 150) * 1000,
            'stok' => fake()->numberBetween(5, 50),
            'status' => 'aktif',
        ];
    }
}
