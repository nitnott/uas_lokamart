@extends('layouts.app')
@section('title', 'Produk')
@section('content')
<h1 class="h4 mb-3">Produk</h1>
<a class="btn btn-success mb-3" href="{{ route('admin.produk.create') }}">Tambah</a>
<form class="d-flex gap-2 mb-3"><input class="form-control" name="cari" value="{{ request('cari') }}" placeholder="Cari nama"><button class="btn btn-outline-success">Cari</button></form>
<div class="table-responsive"><table class="table bg-white"><tr><th>Foto</th><th>Kode</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr>
@forelse($data as $x)
<tr><td>@if($x->gambar)<img src="{{ asset('storage/'.$x->gambar) }}" alt="{{ $x->nama_produk }}" width="60">@else - @endif</td><td>{{ $x->kode_produk }}</td><td>{{ $x->nama_produk }}</td><td>{{ $x->kategori->nama_kategori }}</td><td>Rp {{ number_format($x->harga, 0, ',', '.') }}</td><td>{{ $x->stok }}</td><td>{{ $x->status }}</td><td><a href="{{ route('admin.produk.show', $x) }}">Lihat</a> <a href="{{ route('admin.produk.edit', $x) }}">Ubah</a>
<form class="d-inline" method="POST" action="{{ route('admin.produk.destroy', $x) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn btn-link text-danger p-0">Hapus</button></form></td></tr>
@empty
<tr><td colspan="8">Belum ada data.</td></tr>
@endforelse
</table></div>
{{ $data->links('pagination::bootstrap-5') }}
@endsection
