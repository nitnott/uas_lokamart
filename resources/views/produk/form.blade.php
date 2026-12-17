@extends('layouts.app')
@section('title', 'Form Produk')
@section('content')
<h1 class="h4 mb-3">Form Produk</h1>
<form method="POST" enctype="multipart/form-data" class="card card-body col-md-7" action="{{ $produk->exists ? route('admin.produk.update', $produk) : route('admin.produk.store') }}">
@csrf @if($produk->exists) @method('PUT') @endif
<label class="form-label">Kategori</label><select class="form-select mb-3" name="kategori_id">@foreach($kategori as $k)<option value="{{ $k->id }}" @selected(old('kategori_id', $produk->kategori_id) == $k->id)>{{ $k->nama_kategori }}</option>@endforeach</select>
<label class="form-label">Nama Produk</label><input class="form-control mb-3" type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}">
<label class="form-label">Kode Produk</label><input class="form-control mb-3" type="text" name="kode_produk" value="{{ old('kode_produk', $produk->kode_produk) }}">
<label class="form-label">Deskripsi</label><textarea class="form-control mb-3" name="deskripsi">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
<label class="form-label">Harga</label><input class="form-control mb-3" type="number" name="harga" value="{{ old('harga', $produk->harga) }}">
<label class="form-label">Stok</label><input class="form-control mb-3" type="number" name="stok" value="{{ old('stok', $produk->stok) }}">
<label class="form-label">Status</label><select class="form-select mb-3" name="status">@foreach(['aktif','nonaktif'] as $s)<option @selected(old('status', $produk->status) === $s)>{{ $s }}</option>@endforeach</select>
<label class="form-label">Gambar (JPG/PNG, maks. 2 MB)</label><input class="form-control mb-3" type="file" name="gambar" accept=".jpg,.jpeg,.png">
<button class="btn btn-success">Simpan</button>
</form>
@endsection
