@extends('layouts.app')
@section('title', 'Detail Pesanan')
@section('content')
<h1 class="h4 mb-3">Detail Pesanan</h1>
<p>{{ $pesanan->kode_pesanan }} ({{ ucfirst($pesanan->status) }})<br>Alamat: {{ $pesanan->alamat_pengiriman }}</p>
<ul class="list-group mb-3">@foreach($pesanan->detailPesanan as $d)<li class="list-group-item">{{ $d->produk->nama_produk }} &times; {{ $d->jumlah }} = Rp {{ number_format($d->subtotal, 0, ',', '.') }}</li>@endforeach</ul>
<strong>Total: Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</strong>
@if(auth()->user()->isAdmin() && ! in_array($pesanan->status, ['selesai', 'dibatalkan']))
<form method="POST" action="{{ route('admin.pesanan.status', $pesanan) }}" class="d-flex gap-2 mt-3">@csrf @method('PATCH')<select class="form-select w-auto" name="status">@foreach(['menunggu','diproses','dikirim','selesai','dibatalkan'] as $s)<option @selected($pesanan->status === $s)>{{ $s }}</option>@endforeach</select><button class="btn btn-success">Ubah Status</button></form>
@endif
@endsection
