@extends('layouts.app')
@section('title', 'Semua Pesanan')
@section('content')
<h1 class="h4 mb-3">Semua Pesanan</h1>
<div class="table-responsive"><table class="table bg-white"><tr><th>Kode</th><th>Pelanggan</th><th>Total</th><th>Status</th></tr>
@forelse($data as $x)
<tr><td><a href="{{ route('admin.pesanan.show', $x) }}">{{ $x->kode_pesanan }}</a></td><td>{{ $x->pelanggan->nama_pelanggan }}</td><td>Rp {{ number_format($x->total_harga, 0, ',', '.') }}</td><td>{{ $x->status }}</td></tr>
@empty
<tr><td colspan="4">Belum ada data.</td></tr>
@endforelse
</table></div>
{{ $data->links('pagination::bootstrap-5') }}
@endsection
