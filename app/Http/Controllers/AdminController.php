<?php

namespace App\Http\Controllers;

use App\Models\{Pelanggan, Pesanan, Produk};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function pelanggan() { return view('admin.pelanggan', ['data' => Pelanggan::with('user')->paginate(10)]); }
    public function pesanan() { return view('admin.pesanan', ['data' => Pesanan::with('pelanggan')->latest('id')->paginate(10)]); }
    public function detail(Pesanan $pesanan) { return view('pesanan.show', ['pesanan' => $pesanan->load('detailPesanan.produk')]); }
    public function status(Request $r, Pesanan $pesanan)
    {
        $status = $r->validate(['status' => 'required|in:menunggu,diproses,dikirim,selesai,dibatalkan'])['status'];
        DB::transaction(function () use ($pesanan, $status) {
            $p = Pesanan::lockForUpdate()->findOrFail($pesanan->id);
            abort_if(in_array($p->status, ['selesai', 'dibatalkan']), 422, 'Status pesanan sudah final.');
            if ($status === 'dibatalkan') {
                foreach ($p->detailPesanan as $d) Produk::whereKey($d->produk_id)->increment('stok', $d->jumlah);
            }
            $p->update(['status' => $status]);
        });
        return back()->with('success', 'Status diperbarui.');
    }
}
