<?php

namespace App\Http\Controllers;

use App\Models\{Kategori, Produk};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    public function index(Request $r)
    {
        $data = Produk::with('kategori')->where('nama_produk', 'like', '%'.$r->query('cari').'%')->latest('id')->paginate(10)->withQueryString();
        return view('produk.index', compact('data'));
    }
    public function create() { return $this->form(new Produk); }
    public function edit(Produk $produk) { return $this->form($produk); }
    public function show(Produk $produk) { return view('produk.show', compact('produk')); }
    public function store(Request $r) { return $this->simpan($r, new Produk); }
    public function update(Request $r, Produk $produk) { return $this->simpan($r, $produk); }
    public function destroy(Produk $produk)
    {
        if ($produk->detailPesanan()->exists()) return back()->withErrors('Produk sudah pernah dipesan. Ubah statusnya menjadi nonaktif.');
        $produk->delete();
        if ($produk->gambar) Storage::disk('public')->delete($produk->gambar);
        return redirect()->route('admin.produk.index')->with('success', 'Produk dihapus.');
    }
    private function form(Produk $produk)
    {
        return view('produk.form', ['produk' => $produk, 'kategori' => Kategori::orderBy('nama_kategori')->get()]);
    }
    private function simpan(Request $r, Produk $produk)
    {
        $data = $r->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'nama_produk' => 'required|string|max:150',
            'kode_produk' => ['required', 'string', 'max:30', Rule::unique('produk')->ignore($produk->id)],
            'deskripsi' => 'nullable|string|max:2000',
            'harga' => 'required|numeric|min:1|max:999999999',
            'stok' => 'required|integer|min:0|max:1000000',
            'status' => 'required|in:aktif,nonaktif',
            'gambar' => 'nullable|file|mimes:jpg,jpeg,png|extensions:jpg,jpeg,png|mimetypes:image/jpeg,image/png|max:2048',
        ]);
        $lama = $produk->gambar;
        unset($data['gambar']);
        if ($r->hasFile('gambar')) $data['gambar'] = $r->file('gambar')->store('produk', 'public');
        $produk->fill($data)->save();
        if ($lama && $lama !== $produk->gambar) Storage::disk('public')->delete($lama);
        return redirect()->route('admin.produk.index')->with('success', 'Produk disimpan.');
    }
}
