<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index(Request $r)
    {
        $data = Kategori::withCount('produk')->where('nama_kategori', 'like', '%'.$r->query('cari').'%')->orderBy('nama_kategori')->paginate(10)->withQueryString();
        return view('kategori.index', compact('data'));
    }
    public function create() { return view('kategori.form', ['kategori' => new Kategori]); }
    public function show(Kategori $kategori) { return view('kategori.show', ['kategori' => $kategori->load('produk')]); }
    public function edit(Kategori $kategori) { return view('kategori.form', compact('kategori')); }
    public function store(Request $r) { return $this->simpan($r, new Kategori); }
    public function update(Request $r, Kategori $kategori) { return $this->simpan($r, $kategori); }
    public function destroy(Kategori $kategori)
    {
        if ($kategori->produk()->exists()) return back()->withErrors('Kategori masih memiliki produk.');
        $kategori->delete();
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori dihapus.');
    }
    private function simpan(Request $r, Kategori $kategori)
    {
        $kategori->fill($r->validate([
            'nama_kategori' => ['required', 'string', 'max:100', Rule::unique('kategori')->ignore($kategori->id)],
            'deskripsi' => 'nullable|string|max:1000',
        ]))->save();
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori disimpan.');
    }
}
