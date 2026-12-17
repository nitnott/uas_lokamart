<div class="card card-body my-3">
    <h2 class="h5">Produk dari API</h2>
    <div id="api-status">Memuat...</div>
    <ul id="api-list" class="mb-0"></ul>
</div>
<script>
(async () => {
    const status = document.getElementById('api-status');
    try {
        const res = await fetch("{{ url('/api/v1/products') }}?per_page=5", { headers: { Accept: 'application/json' } });
        const json = await res.json();
        if (!res.ok || !json.success) throw new Error();
        status.textContent = json.data.length ? `Total produk aktif: ${json.meta.total}` : 'Belum ada produk.';
        json.data.forEach(p => {
            const li = document.createElement('li');
            li.textContent = `${p.nama_produk} - Rp ${p.harga.toLocaleString('id-ID')} (stok ${p.stok})`;
            document.getElementById('api-list').append(li);
        });
    } catch (e) {
        status.textContent = 'Gagal memuat data produk. Muat ulang halaman.';
    }
})();
</script>
