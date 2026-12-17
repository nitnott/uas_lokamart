<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Services\CheckoutService;
use Illuminate\Http\Request;

class TokoController extends Controller
{
    public function index(Request $r)
    {
        $data = Produk::with('kategori')->where('status', 'aktif')->where('nama_produk', 'like', '%'.$r->query('cari').'%')
            ->when($r->query('kategori'), fn ($q, $id) => $q->where('kategori_id', $id))->paginate(12)->withQueryString();
        return view('toko.index', ['data' => $data, 'kategori' => \App\Models\Kategori::orderBy('nama_kategori')->get()]);
    }
    public function show(Produk $produk)
    {
        abort_unless($produk->status === 'aktif', 404);
        return view('toko.show', compact('produk'));
    }
    public function keranjang()
    {
        $isi = session('keranjang', []);
        $produk = Produk::findMany(array_keys($isi));
        $total = $produk->sum(fn ($p) => $p->harga * $isi[$p->id]);
        return view('toko.keranjang', compact('isi', 'produk', 'total'));
    }
    // Dipakai untuk menambah (POST) dan mengubah jumlah (PUT).
    public function simpan(Request $r, Produk $produk)
    {
        $jumlah = (int) $r->validate(['jumlah' => 'required|integer|min:1'])['jumlah'];
        if ($r->isMethod('post')) $jumlah += session("keranjang.{$produk->id}", 0);
        if ($produk->status !== 'aktif' || $jumlah > $produk->stok) return back()->withErrors("Stok tidak cukup (tersisa {$produk->stok}).");
        session()->put("keranjang.{$produk->id}", $jumlah);
        return redirect()->route('keranjang')->with('success', 'Keranjang diperbarui.');
    }
    public function hapus(int $id)
    {
        session()->forget("keranjang.{$id}");
        return back()->with('success', 'Produk dikeluarkan dari keranjang.');
    }
    public function checkout(Request $r, CheckoutService $service)
    {
        $data = $r->validate(['alamat_pengiriman' => 'required|string|max:500']);
        $pesanan = $service->proses($r->user()->pelanggan, session('keranjang', []), $data['alamat_pengiriman']);
        session()->forget('keranjang');
        return redirect()->route('pesanan.show', $pesanan)->with('success', 'Checkout berhasil.');
    }
}
