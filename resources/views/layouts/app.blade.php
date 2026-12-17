<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - LokaMart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/lokamart.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">LokaMart</a>
        @auth
            <div class="d-flex flex-wrap gap-3 align-items-center">
                @if(auth()->user()->isAdmin())
                    <a class="link-light" href="{{ route('admin.kategori.index') }}">Kategori</a>
                    <a class="link-light" href="{{ route('admin.produk.index') }}">Produk</a>
                    <a class="link-light" href="{{ route('admin.pesanan') }}">Pesanan</a>
                    <a class="link-light" href="{{ route('admin.pelanggan') }}">Pelanggan</a>
                    @else
                    <a class="link-light" href="{{ route('toko') }}">Belanja</a>
                    <a class="link-light" href="{{ route('keranjang') }}">Keranjang</a>
                    <a class="link-light" href="{{ route('pesanan.index') }}">Pesanan</a>
                    <a class="link-light" href="{{ route('profil') }}">Profil</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">@csrf <button class="btn btn-sm btn-light">Keluar</button></form>
            </div>
        @endauth
    </div>
</nav>
<main class="container py-4">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    @yield('content')
</main>
<footer class="py-3 text-center">LokaMart · Produk UMKM Lokal</footer>
<dialog id="konfirmasi" class="konfirmasi">
    <div class="tanda" aria-hidden="true">!</div>
    <p id="pesan-konfirmasi" class="fw-semibold"></p>
    <form method="dialog" class="d-flex justify-content-center gap-2">
        <button class="btn btn-outline-secondary" value="batal">Batal</button>
        <button id="tombol-ya" class="btn btn-success" value="ya">Ya, lanjutkan</button>
    </form>
</dialog>
<script>
// Ubah teks status di tabel menjadi label berwarna dan tandai menu yang aktif.
const warna = { menunggu: 'warning', diproses: 'info', dikirim: 'primary', selesai: 'success', dibatalkan: 'secondary', aktif: 'success', nonaktif: 'secondary' };
document.querySelectorAll('td').forEach(td => {
    const teks = td.textContent.trim(), w = warna[teks.toLowerCase()];
    if (!w || td.children.length) return;
    const label = document.createElement('span');
    label.className = 'badge text-bg-' + w;
    label.textContent = teks;
    td.replaceChildren(label);
});
document.querySelectorAll('.navbar a.link-light').forEach(a => {
    if (location.pathname.startsWith(new URL(a.href).pathname)) a.classList.add('sekarang');
});

// Pop-up konfirmasi untuk hapus dan ubah data.
const kotak = document.getElementById('konfirmasi');
document.querySelectorAll('form').forEach(form => {
    const metode = form.querySelector('input[name="_method"]')?.value;
    const admin = form.action.includes('/admin/');
    const hapus = metode === 'DELETE' && (admin || form.action.includes('/keranjang/'));
    const ubah = admin && (metode === 'PUT' || metode === 'PATCH');
    if (!hapus && !ubah) return;

    form.removeAttribute('onsubmit');
    form.addEventListener('submit', e => {
        e.preventDefault();
        document.getElementById('pesan-konfirmasi').textContent = hapus ? 'Yakin ingin menghapus data ini?' : 'Simpan perubahan data ini?';
        document.getElementById('tombol-ya').className = 'btn ' + (hapus ? 'btn-danger' : 'btn-success');
        kotak.returnValue = '';
        kotak.onclose = () => { if (kotak.returnValue === 'ya') form.submit(); };
        kotak.showModal();
    });
});
</script>
</body>
</html>
