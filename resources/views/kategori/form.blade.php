@extends('layouts.app')
@section('title', 'Form Kategori')
@section('content')
<h1 class="h4 mb-3">Form Kategori</h1>
<form method="POST" enctype="multipart/form-data" class="card card-body col-md-7" action="{{ $kategori->exists ? route('admin.kategori.update', $kategori) : route('admin.kategori.store') }}">
@csrf @if($kategori->exists) @method('PUT') @endif
<label class="form-label">Nama Kategori</label><input class="form-control mb-3" type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}">
<label class="form-label">Deskripsi</label><textarea class="form-control mb-3" name="deskripsi">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
<button class="btn btn-success">Simpan</button>
</form>
@endsection
