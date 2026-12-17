<?php

namespace Database\Seeders;

use App\Models\{Kategori, Pelanggan, Pesanan, Produk, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create(['name' => 'Admin LokaMart', 'email' => 'admin@lokamart.test', 'role' => 'admin']);

        $pelanggan = collect(range(1, 4))->map(function ($i) {
            $user = User::factory()->create(['email' => "pelanggan{$i}@lokamart.test"]);

            return Pelanggan::factory()->create(['user_id' => $user->id, 'nama_pelanggan' => $user->name]);
        });

        $data = [
            'Makanan' => [['Keripik Singkong Balado', 15000], ['Sambal Bawang Rumahan', 25000]],
            'Minuman' => [['Kopi Bubuk Robusta', 40000], ['Sirup Jahe Merah', 30000]],
            'Kerajinan' => [['Tas Anyaman Bambu', 85000], ['Gantungan Kunci Kayu', 10000]],
            'Fashion' => [['Kain Batik Cap', 120000], ['Sandal Kulit', 95000]],
            'Kecantikan' => [['Sabun Herbal Sereh', 18000], ['Minyak Kelapa Murni', 35000]],
        ];
        $produk = collect();
        foreach ($data as $nama => $items) {
            $kategori = Kategori::factory()->create(['nama_kategori' => $nama, 'deskripsi' => "Produk UMKM kategori {$nama}"]);
            foreach ($items as [$namaProduk, $harga]) {
                $produk->push(Produk::factory()->for($kategori)->create([
                    'nama_produk' => $namaProduk,
                    'kode_produk' => sprintf('LKM-%03d', $produk->count() + 1),
                    'harga' => $harga,
                ]));
            }
        }

        foreach ($pelanggan as $i => $p) {
            $pesanan = Pesanan::factory()->for($p)->create(['alamat_pengiriman' => $p->alamat]);
            $total = 0;
            foreach ([$produk[$i], $produk[$i + 5]] as $item) {
                $jumlah = $i % 2 + 1;
                $subtotal = $item->harga * $jumlah;
                $pesanan->detailPesanan()->create([
                    'produk_id' => $item->id, 'jumlah' => $jumlah,
                    'harga' => $item->harga, 'subtotal' => $subtotal,
                ]);
                $total += $subtotal;
            }
            $pesanan->update(['total_harga' => $total]);
        }
    }
}
