@extends('layouts.app')
@section('title', 'Belanja')
@section('content')
@include('partials.hero')
<form class="d-flex gap-2 mb-3">
    <input type="hidden" name="kategori" value="{{ request('kategori') }}">
    <input class="form-control" name="cari" value="{{ request('cari') }}" placeholder="Cari produk">
    <button class="btn btn-success">Cari</button>
</form>
<div class="d-flex flex-wrap gap-2 mb-4">
    <a class="chip {{ request('kategori') ? '' : 'aktif' }}" href="{{ route('toko') }}">Semua</a>
    @foreach($kategori as $k)
        <a class="chip {{ request('kategori') == $k->id ? 'aktif' : '' }}" href="{{ route('toko', ['kategori' => $k->id]) }}">{{ $k->nama_kategori }}</a>
    @endforeach
</div>
<div class="row g-3 mb-3">
    @forelse($data as $p)
        <div class="col-6 col-md-3">
            <div class="card h-100 position-relative">
                @if($p->gambar)
                    <img src="{{ asset('storage/'.$p->gambar) }}" class="card-img-top" alt="{{ $p->nama_produk }}">
                @else
                    <div class="foto-kosong">{{ mb_substr($p->nama_produk, 0, 1) }}</div>
                @endif
                <div class="card-body">
                    <small class="text-muted">{{ $p->kategori->nama_kategori }}</small>
                    <a class="d-block fw-semibold stretched-link text-decoration-none" href="{{ route('toko.show', $p) }}">{{ $p->nama_produk }}</a>
                    <div class="fw-bold mb-2">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
                    @if($p->stok < 1)
                        <span class="badge text-bg-secondary">Habis</span>
                    @elseif($p->stok <= 5)
                        <span class="badge text-bg-warning">Sisa {{ $p->stok }}</span>
                    @else
                        <span class="badge text-bg-success">Tersedia</span>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <p>Produk tidak ditemukan.</p>
    @endforelse
</div>
{{ $data->links('pagination::bootstrap-5') }}
@endsection
