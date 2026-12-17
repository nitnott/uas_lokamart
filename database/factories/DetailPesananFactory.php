<?php

namespace Database\Factories;

use App\Models\{DetailPesanan, Kategori, Pelanggan, Pesanan, Produk, User};
use Illuminate\Database\Eloquent\Factories\Factory;

class DetailPesananFactory extends Factory
{
    public function definition(): array
    {
        return [
            'pesanan_id' => Pesanan::factory(),
            'produk_id' => Produk::factory(),
            'jumlah' => 1,
            'harga' => 10000,
            'subtotal' => 10000,
        ];
    }
}
