## Deployment

Status: **belum di-hosting**. Pengujian production dilakukan sebagai simulasi lokal.

### Konfigurasi production
Gunakan `.env.production.example` sebagai dasar `.env` di server: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` sesuai domain, dan `APP_KEY` dibuat di server. `.env.example` tetap dipakai untuk pengembangan lokal.

### Persiapan database
Buat database MySQL kosong dan pengguna khusus dengan hak hanya pada database itu (bukan `root`), lalu isi `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.

### Langkah deployment (hosting)
```
composer install --no-dev --optimize-autoloader
php artisan key:generate --force    # hanya saat pemasangan pertama
php artisan migrate --force
php artisan storage:link
php artisan optimize
```
Arahkan document root ke folder `public`, beri izin tulis pada `storage` dan `bootstrap/cache`, dan aktifkan HTTPS. Jangan menjalankan seeder: akun contoh memakai password yang diketahui umum. Akun admin pertama dibuat manual.

`php artisan optimize` menyimpan cache konfigurasi, route, dan view. Jalankan `php artisan optimize:clear` setelah mengubah `.env`, dan **sebelum** `php artisan test` (cache konfigurasi dapat membuat tes menghapus database asli).

### Menjalankan aplikasi
Lokal: `php artisan serve`. Server: melalui Apache atau Nginx ke folder `public`.

### Simulasi lokal
1. Jalankan Laragon, buat database kosong `lokamart_produksi` (root tanpa password).
2. `powershell -ExecutionPolicy Bypass -File scripts\simulasi_deployment.ps1`
3. Hasil tercatat di `docs/bukti/simulasi_deployment.txt`.

### Keamanan .env
`.env` berisi rahasia dan tercantum di `.gitignore`. Periksa dengan `powershell -ExecutionPolicy Bypass -File scripts\amankan_env.ps1`. Jika `.env` pernah di-commit, mengeluarkannya dari tracking tidak menghapus riwayat: ganti `APP_KEY` dan password, serta bersihkan riwayat sebelum push.
