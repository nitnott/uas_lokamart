@extends('layouts.app')
@section('title', 'Riwayat Pesanan')
@section('content')
<h1 class="h4 mb-3">Riwayat Pesanan</h1>
<div class="table-responsive"><table class="table bg-white">
<tr><th>Kode</th><th>Tanggal</th><th>Total</th><th>Status</th></tr>
@forelse($pesanan as $p)
<tr><td><a href="{{ route('pesanan.show', $p) }}">{{ $p->kode_pesanan }}</a></td><td>{{ $p->tanggal_pesanan->format('d/m/Y') }}</td><td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td><td>{{ ucfirst($p->status) }}</td></tr>
@empty
<tr><td colspan="4">Belum ada pesanan.</td></tr>
@endforelse
</table></div>
{{ $pesanan->links('pagination::bootstrap-5') }}
@endsection
