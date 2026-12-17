<?php

namespace App\Services;

use App\Models\{Pelanggan, Pesanan, Produk};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    /** @param array<int,int> $keranjang [produk_id => jumlah] */
    public function proses(Pelanggan $pelanggan, array $keranjang, string $alamat): Pesanan
    {
        if (! $keranjang) $this->tolak('Keranjang kosong.');

        return DB::transaction(function () use ($pelanggan, $keranjang, $alamat) {
            // Kunci baris produk (urut id) agar checkout bersamaan tidak membuat stok minus.
            $produk = Produk::whereIn('id', array_keys($keranjang))->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $baris = [];
            $total = 0;
            foreach ($keranjang as $id => $jumlah) {
                $p = $produk->get($id);
                if (! $p || $p->status !== 'aktif') $this->tolak('Ada produk yang tidak tersedia.');
                if ($jumlah < 1) $this->tolak('Jumlah tidak valid.');
                if ($jumlah > $p->stok) $this->tolak("Stok {$p->nama_produk} tidak cukup (tersisa {$p->stok}).");
                $subtotal = $p->harga * $jumlah;
                $total += $subtotal;
                $baris[] = ['produk_id' => $p->id, 'jumlah' => $jumlah, 'harga' => $p->harga, 'subtotal' => $subtotal];
            }
            $pesanan = $pelanggan->pesanan()->create([
                'kode_pesanan' => 'LKM-'.Str::ulid(), 'tanggal_pesanan' => now(), 'total_harga' => $total,
                'status' => 'menunggu', 'alamat_pengiriman' => $alamat,
            ]);
            foreach ($baris as $b) {
                $pesanan->detailPesanan()->create($b);
                $produk[$b['produk_id']]->decrement('stok', $b['jumlah']);
            }
            return $pesanan;
        }, 3);
    }
    private function tolak(string $pesan): never
    {
        throw ValidationException::withMessages(['keranjang' => $pesan]);
    }
}
