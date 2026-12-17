@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
<h1 class="h4 mb-3">Kategori</h1>
<a class="btn btn-success mb-3" href="{{ route('admin.kategori.create') }}">Tambah</a>
<form class="d-flex gap-2 mb-3"><input class="form-control" name="cari" value="{{ request('cari') }}" placeholder="Cari nama"><button class="btn btn-outline-success">Cari</button></form>
<div class="table-responsive"><table class="table bg-white"><tr><th>Nama</th><th>Jumlah Produk</th><th>Aksi</th></tr>
@forelse($data as $x)
<tr><td>{{ $x->nama_kategori }}</td><td>{{ $x->produk_count }}</td><td><a href="{{ route('admin.kategori.show', $x) }}">Lihat</a> <a href="{{ route('admin.kategori.edit', $x) }}">Ubah</a>
<form class="d-inline" method="POST" action="{{ route('admin.kategori.destroy', $x) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn btn-link text-danger p-0">Hapus</button></form></td></tr>
@empty
<tr><td colspan="3">Belum ada data.</td></tr>
@endforelse
</table></div>
{{ $data->links('pagination::bootstrap-5') }}
@endsection
