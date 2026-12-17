@extends('layouts.app')
@section('title', 'Keranjang')
@section('content')
<h1 class="h4 mb-3">Keranjang</h1>
@forelse($produk as $p)
<div class="card card-body mb-2"><strong>{{ $p->nama_produk }}</strong> Subtotal: Rp {{ number_format($p->harga * $isi[$p->id], 0, ',', '.') }}
<div class="d-flex gap-2 mt-2"><form method="POST" action="{{ route('keranjang.ubah', $p) }}" class="d-flex gap-2">@csrf @method('PUT')<input class="form-control" type="number" name="jumlah" min="1" value="{{ $isi[$p->id] }}"><button class="btn btn-outline-success">Ubah</button></form>
<form method="POST" action="{{ route('keranjang.hapus', $p->id) }}">@csrf @method('DELETE')<button class="btn btn-outline-danger">Hapus</button></form></div></div>
@empty
<p>Keranjang kosong.</p>
@endforelse
@if($produk->isNotEmpty())
<p class="fw-bold">Total: Rp {{ number_format($total, 0, ',', '.') }}</p>
<form method="POST" action="{{ route('checkout') }}">@csrf<textarea class="form-control mb-2" name="alamat_pengiriman" placeholder="Alamat pengiriman" required>{{ old('alamat_pengiriman', auth()->user()->pelanggan->alamat) }}</textarea><button class="btn btn-success">Checkout</button></form>
@endif
@endsection
