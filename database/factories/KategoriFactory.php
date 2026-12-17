<?php

namespace Database\Factories;

use App\Models\{DetailPesanan, Kategori, Pelanggan, Pesanan, Produk, User};
use Illuminate\Database\Eloquent\Factories\Factory;

class KategoriFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_kategori' => 'Kategori '.fake()->unique()->numerify('####'),
            'deskripsi' => fake()->sentence(),
        ];
    }
}
