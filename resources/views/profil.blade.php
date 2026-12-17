@extends('layouts.app')
@section('title', 'Profil Saya')
@section('content')
<h1 class="h4 mb-3">Profil Saya</h1>
<form method="POST" action="{{ route('profil') }}" class="card card-body col-md-6">
@csrf @method('PUT')
<label class="form-label" for="nama_pelanggan">Nama</label>
<input class="form-control mb-3" id="nama_pelanggan" name="nama_pelanggan" type="text" value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}">
<label class="form-label" for="nomor_telepon">Nomor Telepon</label>
<input class="form-control mb-3" id="nomor_telepon" name="nomor_telepon" type="text" value="{{ old('nomor_telepon', $pelanggan->nomor_telepon) }}">
<label class="form-label" for="alamat">Alamat</label>
<input class="form-control mb-3" id="alamat" name="alamat" type="text" value="{{ old('alamat', $pelanggan->alamat) }}">
<button class="btn btn-success">Simpan</button>
</form>
@endsection
