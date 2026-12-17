<?php

namespace App\Http\Controllers;

use App\Models\{Kategori, Pelanggan, Pesanan, Produk};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AkunController extends Controller
{
    public function admin()
    {
        return view('dashboard.admin', [
            'ringkasan' => ['Produk' => Produk::count(), 'Kategori' => Kategori::count(), 'Pelanggan' => Pelanggan::count(), 'Pesanan' => Pesanan::count()],
            'pesanan' => Pesanan::with('pelanggan')->latest('tanggal_pesanan')->take(5)->get(),
        ]);
    }

    public function pelanggan(Request $request)
    {
        return view('dashboard.pelanggan', [
            'produk' => Produk::where('status', 'aktif')->latest()->take(4)->get(),
            'pesanan' => $request->user()->pelanggan->pesanan()->latest('tanggal_pesanan')->take(5)->get(),
        ]);
    }

    public function riwayat(Request $request)
    {
        return view('pesanan.index', ['pesanan' => $request->user()->pelanggan->pesanan()->latest('tanggal_pesanan')->paginate(10)]);
    }

    public function detail(Pesanan $pesanan)
    {
        Gate::authorize('view', $pesanan);

        return view('pesanan.show', ['pesanan' => $pesanan->load('detailPesanan.produk')]);
    }

    public function profil(Request $request)
    {
        return view('profil', ['pelanggan' => $request->user()->pelanggan]);
    }

    public function simpanProfil(Request $request)
    {
        $data = $request->validate([
            'nama_pelanggan' => 'required|string|max:150',
            'nomor_telepon' => ['nullable', 'regex:/^[0-9+]{8,20}$/'],
            'alamat' => 'nullable|string|max:500',
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $data) {
            $request->user()->pelanggan->update($data);
            $request->user()->update(['name' => $data['nama_pelanggan']]);
        });

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}