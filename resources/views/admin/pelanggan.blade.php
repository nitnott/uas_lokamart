@extends('layouts.app')
@section('title', 'Data Pelanggan')
@section('content')
<h1 class="h4 mb-3">Data Pelanggan</h1>
<div class="table-responsive"><table class="table bg-white"><tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Alamat</th></tr>
@forelse($data as $x)
<tr><td>{{ $x->nama_pelanggan }}</td><td>{{ $x->user->email }}</td><td>{{ $x->nomor_telepon }}</td><td>{{ $x->alamat }}</td></tr>
@empty
<tr><td colspan="4">Belum ada data.</td></tr>
@endforelse
</table></div>
{{ $data->links('pagination::bootstrap-5') }}
@endsection
