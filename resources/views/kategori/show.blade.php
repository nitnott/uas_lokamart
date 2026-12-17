@extends('layouts.app')
@section('title', 'Detail Kategori')
@section('content')
<h1 class="h4 mb-3">Detail Kategori</h1>
<h2 class="h5">{{ $kategori->nama_kategori }}</h2><p>{{ $kategori->deskripsi }}</p><ul>@foreach($kategori->produk as $p)<li>{{ $p->nama_produk }}</li>@endforeach</ul>
@endsection
