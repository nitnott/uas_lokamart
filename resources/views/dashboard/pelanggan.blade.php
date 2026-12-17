@extends('layouts.app')
@section('title', 'Dashboard Pelanggan')
@section('content')
<h1 class="h4 mb-3">Dashboard Pelanggan</h1>
@include('partials.hero')
<h2 class="h5">Produk Terbaru</h2>
<div class="row g-3 mb-4">@forelse($produk as $item)<div class="col-6 col-md-3"><div class="card card-body h-100">@if($item->gambar)<img src="{{ asset('storage/'.$item->gambar) }}" alt="{{ $item->nama_produk }}" class="img-fluid mb-2">@endif{{ $item->nama_produk }}<strong>Rp {{ number_format($item->harga, 0, ',', '.') }}</strong></div></div>@empty<p>Belum ada produk.</p>@endforelse</div>
<h2 class="h5">Pesanan Terakhir</h2>
<div class="table-responsive"><table class="table bg-white">
<tr><th>Kode</th><th>Tanggal</th><th>Total</th><th>Status</th></tr>
@forelse($pesanan as $p)
<tr><td><a href="{{ route('pesanan.show', $p) }}">{{ $p->kode_pesanan }}</a></td><td>{{ $p->tanggal_pesanan->format('d/m/Y') }}</td><td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td><td>{{ ucfirst($p->status) }}</td></tr>
@empty
<tr><td colspan="4">Belum ada pesanan.</td></tr>
@endforelse
</table></div>
@include('partials.produk-api')
@endsection
