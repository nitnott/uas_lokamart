<?php

namespace Database\Factories;

use App\Models\{DetailPesanan, Kategori, Pelanggan, Pesanan, Produk, User};
use Illuminate\Database\Eloquent\Factories\Factory;

class PelangganFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nama_pelanggan' => fake()->name(),
            'nomor_telepon' => fake()->numerify('08##########'),
            'alamat' => fake()->address(),
        ];
    }
}
