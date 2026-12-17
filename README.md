# LokaMart – Sistem Penjualan Online Produk UMKM Lokal

UAS Rekayasa Web, Universitas Pamulang, Semester 3, 2026/2027.
**Rahmat Adi Saputra**, NIM 251011700632. Tema: TokoLokal – Toko Online UMKM.

## Fitur dan Peran
- **Admin:** dashboard, CRUD kategori dan produk (dengan upload gambar), data pelanggan, semua pesanan, ubah status.
- **Pelanggan:** registrasi, belanja, keranjang, checkout, riwayat dan detail pesanan, profil.
- **Aturan bisnis:** checkout memakai `DB::transaction` dan `lockForUpdate`, total dihitung di server, stok berkurang otomatis, pesanan ditolak jika stok kurang.
- **Keamanan:** CSRF, hash password, pembatasan percobaan login, middleware role, Policy pesanan, escaping Blade.

## Teknologi
Laravel, MySQL/MariaDB, Blade, Bootstrap 5, JavaScript, Sanctum, PHPUnit, Laragon.

## Database
| Tabel | Relasi |
|---|---|
| users | hasOne pelanggan |
| kategori | hasMany produk |
| produk | belongsTo kategori |
| pelanggan | belongsTo user, hasMany pesanan |
| pesanan | belongsTo pelanggan, hasMany detail_pesanan |
| detail_pesanan | belongsTo pesanan dan produk |

![ERD](docs/erd/lokamart_erd.png)

## Instalasi
```
composer install
copy .env.example .env
php artisan key:generate
```
Buat database `lokamart`, lalu atur `.env`: `DB_CONNECTION=mysql`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `APP_LOCALE=id`.
```
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
Untuk mengisi ulang dari awal (menghapus semua data): `php artisan migrate:fresh --seed`.

## Akun Uji (hanya lokal)
| Peran | Email | Password |
|---|---|---|
| Admin | admin@lokamart.test | password |
| Pelanggan | pelanggan1@lokamart.test s.d. pelanggan4 | password |

## API (`/api/v1`)
| Method | Endpoint | Akses |
|---|---|---|
| POST | /login | publik |
| POST | /logout | token |
| GET | /products, /products/{id} | publik (hanya produk aktif, kecuali token admin) |
| POST, PUT, DELETE | /products, /products/{id} | admin |
| POST | /checkout | pelanggan |

Filter: `cari`, `kategori_id`, `harga_min`, `harga_max`, `per_page`. Respons memuat `success`, `message`, `data`.

**Postman:** import `docs/postman/LokaMart_API.postman_collection.json`, atur `base_url`, lalu jalankan login lebih dulu.

## Pengujian
`php artisan test`. Cakupan: autentikasi, otorisasi, CRUD produk, upload, API, dan checkout.

## Debugging
### 1. Foto produk tidak tampil
- **Gejala:** foto tidak muncul di aplikasi.
- **Penyebab:** daftar produk admin dan dashboard pelanggan tidak memiliki tag gambar, dan produk contoh tidak memiliki gambar.
- **File:** `resources/views/produk/index.blade.php`, `resources/views/dashboard/pelanggan.blade.php`.
- **Solusi:** menambahkan tag gambar, menjalankan `php artisan storage:link`, lalu mengunggah foto.
- **Verifikasi:** (tulis hasil pengecekan Anda)

### 2. (diisi dari masalah nyata)
Gejala / Penyebab / File / Solusi / Verifikasi

### 3. (diisi dari masalah nyata)
Gejala / Penyebab / File / Solusi / Verifikasi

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

