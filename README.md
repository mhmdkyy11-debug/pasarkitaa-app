# PasarKita (Laravel)

Migrasi proyek `marketplace/proyek_market` (PHP native) ke Laravel 11/12.
Folder ini adalah **lapisan aplikasi**: ditimpakan ke instalasi Laravel baru.

## Pemasangan

Prasyarat: PHP 8.2+, Composer, MySQL (XAMPP boleh).

```bash
# 1. Buat project Laravel kosong
composer create-project laravel/laravel pasarkita
cd pasarkita

# 2. Salin isi folder ini ke dalam project (timpa file yang sama)
#    app/  database/  lang/  public/  resources/  routes/

# 3. Hapus file bawaan yang tidak terpakai
#    database/factories/UserFactory.php
#    database/migrations/0001_01_01_000000_create_users_table.php  (sudah tertimpa versi baru, biarkan)
```

Ubah `.env`:

```
APP_NAME=PasarKita
APP_LOCALE=id
APP_FALLBACK_LOCALE=en
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_pasarkita
DB_USERNAME=root
DB_PASSWORD=
```

Ubah `config/app.php`: `'timezone' => 'Asia/Jakarta',`

Buat database kosong `db_pasarkita` (phpMyAdmin), lalu:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka http://127.0.0.1:8000

| Peran | Username | Kata sandi |
|---|---|---|
| Pembeli | demo | demo123 |
| Admin | admin | admin123 |

Ganti kedua kata sandi sebelum dipakai di luar komputer sendiri.

## Pesanan kedaluwarsa

Pesanan yang tidak dibayar dalam 24 jam dibatalkan dan stoknya dikembalikan. Ada dua jalur:

1. Otomatis saat halaman pesanan / admin dibuka (cukup untuk XAMPP).
2. Terjadwal tiap 5 menit. Di server, tambahkan cron: `* * * * * php /path/artisan schedule:run`
   (lokal bisa dicoba dengan `php artisan schedule:work`).

## Peta dari proyek lama

| Lama | Baru |
|---|---|
| koneksi.php (tabel/seed) | database/migrations, database/seeders |
| koneksi.php (helper, login) | AppServiceProvider (@rp), middleware auth + AdminOnly |
| index.php | KatalogController (+ halaman detail produk) |
| keranjang.php | KeranjangController (tersimpan di tabel `keranjang`) |
| checkout.php | CheckoutController + CheckoutRequest + PesananService |
| bayar.php | PembayaranController |
| pesanan.php | PesananController |
| login.php / logout.php | AuthController |
| admin*.php | Admin\DashboardController, ProdukController, PesananController |
| style.css | public/css/app.css |

## Tambahan dibanding versi lama

- Stok: berkurang saat checkout (dikunci di transaksi), kembali saat pesanan batal.
- Halaman detail produk, kategori, filter harga, urutan, pagination.
- Keranjang tersimpan di database dan ikut ke perangkat lain.
- Dashboard admin: omzet, grafik 7 hari, stok menipis, pesanan terbaru.
- Admin bisa memajukan status satu langkah atau membatalkan pesanan.
- Validasi berbahasa Indonesia, CSRF di semua form, pembatasan percobaan login.

## Catatan

- Pembayaran masih simulasi. Untuk toko sungguhan, sambungkan payment gateway
  (Midtrans/Xendit) dan ubah status lewat webhook, bukan tombol "Saya sudah bayar".
- Produk contoh tidak punya foto; tampil sebagai ubin berinisial. Unggah foto lewat Admin > Produk > Ubah.
- Font dimuat dari Google Fonts. Tanpa internet, tampilan memakai font sistem.
