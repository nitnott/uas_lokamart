@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="hero">
    <h2>Halo, {{ auth()->user()->name }}!</h2>
    <p class="mb-3">Kelola toko LokaMart dari satu tempat.</p>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-light" href="{{ route('admin.produk.create') }}">+ Tambah Produk</a>
        <a class="btn btn-outline-light" href="{{ route('admin.kategori.create') }}">+ Tambah Kategori</a>
        <a class="btn btn-outline-light" href="{{ route('admin.pesanan') }}">Kelola Pesanan</a>
    </div>
</div>
@php($gaya = ['Produk' => ['📦', '#1f5c45'], 'Kategori' => ['🏷️', '#b7791f'], 'Pelanggan' => ['👥', '#2b6cb0'], 'Pesanan' => ['🧾', '#9b2c5a']])
<div class="row g-3 mb-4">
    @foreach($ringkasan as $label => $jumlah)
        <div class="col-6 col-md-3">
            <div class="card card-body stat h-100" style="--warna: {{ $gaya[$label][1] }}">
                <span class="ikon" aria-hidden="true">{{ $gaya[$label][0] }}</span>
                <strong>{{ $jumlah }}</strong>
                <span class="text-muted">{{ $label }}</span>
            </div>
        </div>
    @endforeach
</div>
<h2 class="h5">Pesanan Terbaru</h2>
<div class="table-responsive mb-3">
    <table class="table table-hover">
        <tr><th>Kode</th><th>Pelanggan</th><th>Total</th><th>Status</th></tr>
        @forelse($pesanan as $p)
            <tr>
                <td><a href="{{ route('admin.pesanan.show', $p) }}">{{ $p->kode_pesanan }}</a></td>
                <td>{{ $p->pelanggan->nama_pelanggan }}</td>
                <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                <td><span class="badge text-bg-{{ ['menunggu' => 'warning', 'diproses' => 'info', 'dikirim' => 'primary', 'selesai' => 'success', 'dibatalkan' => 'secondary'][$p->status] }}">{{ ucfirst($p->status) }}</span></td>
            </tr>
        @empty
            <tr><td colspan="4">Belum ada pesanan.</td></tr>
        @endforelse
    </table>
</div>
@include('partials.produk-api')
@endsection
