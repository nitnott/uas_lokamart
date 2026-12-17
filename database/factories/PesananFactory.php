<?php

namespace Database\Factories;

use App\Models\{DetailPesanan, Kategori, Pelanggan, Pesanan, Produk, User};
use Illuminate\Database\Eloquent\Factories\Factory;

class PesananFactory extends Factory
{
    public function definition(): array
    {
        return [
            'pelanggan_id' => Pelanggan::factory(),
            'kode_pesanan' => fake()->unique()->bothify('LKM-########'),
            'tanggal_pesanan' => now(),
            'total_harga' => 0,
            'status' => 'menunggu',
            'alamat_pengiriman' => fake()->address(),
        ];
    }
}
