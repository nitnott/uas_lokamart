<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\{ProdukCollection, ProdukResource};
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProdukController extends Controller
{
    public function index(Request $r)
    {
        $f = $r->validate(['cari' => 'nullable|string', 'kategori_id' => 'nullable|integer', 'harga_min' => 'nullable|numeric', 'harga_max' => 'nullable|numeric', 'per_page' => 'nullable|integer|min:1|max:50']);
        $admin = $r->user('sanctum')?->isAdmin();
        $data = Produk::with('kategori')
            ->when(! $admin, fn ($q) => $q->where('status', 'aktif'))
            ->when($f['cari'] ?? null, fn ($q, $v) => $q->where('nama_produk', 'like', "%{$v}%"))
            ->when($f['kategori_id'] ?? null, fn ($q, $v) => $q->where('kategori_id', $v))
            ->when(isset($f['harga_min']), fn ($q) => $q->where('harga', '>=', $f['harga_min']))
            ->when(isset($f['harga_max']), fn ($q) => $q->where('harga', '<=', $f['harga_max']))
            ->latest('id')->paginate($f['per_page'] ?? 10)->withQueryString();

        return (new ProdukCollection($data))->additional(['success' => true, 'message' => 'Request berhasil']);
    }

    public function show(Request $r, Produk $produk)
    {
        abort_unless($produk->status === 'aktif' || $r->user('sanctum')?->isAdmin(), 404);

        return $this->ok($produk);
    }

    public function store(Request $r)
    {
        return $this->ok(Produk::create($this->data($r)), 201);
    }

    public function update(Request $r, Produk $produk)
    {
        $produk->update($this->data($r, $produk));

        return $this->ok($produk);
    }

    public function destroy(Produk $produk)
    {
        if ($produk->detailPesanan()->exists()) {
            throw ValidationException::withMessages(['produk' => 'Produk sudah pernah dipesan.']);
        }
        $produk->delete();
        if ($produk->gambar) Storage::disk('public')->delete($produk->gambar);

        return response()->json(['success' => true, 'message' => 'Produk dihapus', 'data' => null]);
    }

    private function data(Request $r, ?Produk $produk = null): array
    {
        return $r->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'nama_produk' => 'required|string|max:150',
            'kode_produk' => ['required', 'string', 'max:30', Rule::unique('produk')->ignore($produk?->id)],
            'deskripsi' => 'nullable|string|max:2000',
            'harga' => 'required|numeric|min:1|max:999999999',
            'stok' => 'required|integer|min:0|max:1000000',
            'status' => 'required|in:aktif,nonaktif',
        ]);
    }

    private function ok(Produk $produk, int $kode = 200)
    {
        return (new ProdukResource($produk->load('kategori')))
            ->additional(['success' => true, 'message' => 'Request berhasil'])
            ->response()->setStatusCode($kode);
    }
}
