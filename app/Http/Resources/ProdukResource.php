<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProdukResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id, 'kode_produk' => $this->kode_produk, 'nama_produk' => $this->nama_produk,
            'deskripsi' => $this->deskripsi, 'harga' => (float) $this->harga, 'stok' => $this->stok, 'status' => $this->status,
            'kategori' => ['id' => $this->kategori_id, 'nama' => $this->kategori->nama_kategori],
            'gambar_url' => $this->gambar ? asset('storage/'.$this->gambar) : null,
        ];
    }
}
