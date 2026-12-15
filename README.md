# CRUD Data Campaign Iklan - UAS Rekayasa Web

Nama  : ...
NIM   : ...
Kelas : ...

Aplikasi web Laravel untuk mengelola **Data Campaign Iklan** (NIM akhir 4).
Kolom: ID Campaign, Gambar, Nama Produk, Platform, Durasi, Biaya.

## Fitur
- Halaman depan (publik) tanpa login, menampilkan data campaign dalam bentuk card
- Login admin pakai **username** dan password (dibuat manual, tanpa Breeze/Jetstream)
- CRUD data campaign + upload gambar
- Tabel daftar pakai DataTables
- Validasi input
- Export laporan PDF (dompdf)

## Akun Login
- Username: `admin`
- Password: `admin123`

## Cara Install (Laragon / XAMPP)
1. `composer install`
2. Copy `.env.example` jadi `.env`
3. Buat database `db_uas_nim` di phpMyAdmin, sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di `.env`
4. `php artisan key:generate`
5. `php artisan migrate --seed`
6. `php artisan serve`, lalu buka http://127.0.0.1:8000

## Deploy ke Wasmer
1. Daftar di https://wasmer.io lalu install Wasmer CLI (lihat https://docs.wasmer.io/install)
2. Login: `wasmer login`
3. Clone repo GitHub kamu (supaya file `.env` tidak ikut), lalu masuk ke foldernya
4. Install library: `composer install --no-dev --optimize-autoloader`
5. Edit `app.yaml`: ganti `name` (contoh `crud-uas-123456`) dan `owner` (username Wasmer kamu)
6. Deploy: `wasmer deploy`
7. Buat APP_KEY: jalankan `php artisan key:generate --show`, lalu
   `wasmer app secret create APP_KEY base64:xxxxx` (pakai hasil tadi)
8. Deploy ulang: `wasmer deploy`

Waktu deploy, Wasmer otomatis membuat database MySQL dan menjalankan `php artisan migrate --seed` (diatur di `app.yaml`).
Link deploy-nya berbentuk `https://nama-app.wasmer.app`.

Kalau tabel belum terbentuk, buat secret `SETUP_TOKEN` (misalnya `wasmer app secret create SETUP_TOKEN rahasia123`),
deploy ulang, lalu buka `https://nama-app.wasmer.app/setup/rahasia123` sekali.
