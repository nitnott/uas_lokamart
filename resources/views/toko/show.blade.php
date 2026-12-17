@extends('layouts.app')
@section('title', 'Detail Produk')
@section('content')
<h1 class="h4 mb-3">Detail Produk</h1>
@if($produk->gambar)<img src="{{ asset('storage/'.$produk->gambar) }}" alt="{{ $produk->nama_produk }}" class="img-fluid mb-3" style="max-width:300px">@endif
<h2 class="h5">{{ $produk->nama_produk }}</h2><p>{{ $produk->deskripsi }}</p><p>Rp {{ number_format($produk->harga, 0, ',', '.') }} | Stok: {{ $produk->stok }} | {{ $produk->kategori->nama_kategori }}</p>
<form method="POST" action="{{ route('keranjang.tambah', $produk) }}" class="d-flex gap-2">@csrf<input class="form-control w-auto" type="number" name="jumlah" value="1" min="1" max="{{ $produk->stok }}"><button class="btn btn-success" @disabled($produk->stok < 1)>Tambah ke Keranjang</button></form>
@endsection
