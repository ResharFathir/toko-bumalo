# Bumalo — Alur Proses Website

Bumalo adalah website ecommerce sepatu. Pelanggan dapat mencari dan membeli produk, sedangkan admin mengelola katalog, pesanan, voucher, dan pesan pelanggan.

## Alur pelanggan

1. **Jelajahi katalog** — Pengunjung membuka halaman Beranda atau Produk, lalu mencari produk dan menyaring katalog berdasarkan kategori maupun brand.
2. **Lihat detail produk** — Pilih kartu produk untuk melihat informasi, foto, harga, pilihan ukuran, dan stok setiap ukuran.
3. **Atur keranjang** — Tambahkan produk dengan ukuran dan jumlah yang tersedia. Isi keranjang dapat diperbarui atau dihapus; voucher dapat diterapkan bila tersedia.
4. **Masuk atau daftar** — Checkout memerlukan akun pelanggan. Pengunjung dapat masuk atau membuat akun sebelum melanjutkan.
5. **Checkout** — Pelanggan mengisi nama, nomor telepon, alamat, catatan, metode pengiriman, dan metode pembayaran. Sistem memeriksa ulang harga dan stok sebelum membuat pesanan.
6. **Pantau pesanan** — Pesanan memiliki nomor dan status. Pelanggan dapat melihat riwayat serta detail pesanan, mengunggah bukti pembayaran untuk transfer manual, atau membatalkan pesanan sesuai status yang diizinkan.
7. **Fitur akun lainnya** — Pelanggan yang masuk dapat mengelola profil dan password, menyimpan produk ke wishlist, serta menulis ulasan.
8. **Hubungi toko** — Pengunjung dapat mengirim pesan melalui halaman Kontak dan berlangganan newsletter.

## Alur admin

1. Admin masuk melalui halaman **`/admin/login`**.
2. Dashboard admin menyediakan akses ke pengelolaan produk, pesanan, voucher, dan pesan pelanggan.
3. Admin dapat menambah, mengubah, dan menghapus produk; mengatur brand, kategori, harga, gambar, status aktif, serta stok terpisah untuk setiap ukuran.
4. Admin memeriksa pesanan dan memperbarui statusnya. Perubahan status pembayaran dan pesanan ditampilkan kepada pelanggan di halaman pesanan.
5. Admin dapat membuat atau mengubah status voucher serta membaca dan menghapus pesan kontak.

## Akun admin lokal

Seeder proyek menyiapkan akun berikut:

- Email: `admin@bumalo.id`
- Password awal: `AdminBumalo123!`

Ganti password awal setelah masuk ke aplikasi.

## Menjalankan aplikasi

Pastikan PHP, Composer, Node.js, dan database sudah tersedia. Dari direktori proyek:

```bash
composer install
copy .env.example .env
php artisan key:generate
```

Atur koneksi database di `.env`, lalu jalankan:

```bash
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Buka alamat lokal yang ditampilkan oleh `php artisan serve`. Untuk pengembangan aset frontend, gunakan `npm run dev` di terminal terpisah.

## Reset password admin

Gunakan tautan **Lupa password?** di halaman login admin. Tautan reset memakai konfigurasi email Laravel. Pada konfigurasi lokal dengan mailer `log`, pesan reset ditulis ke `storage/logs/laravel.log`; atur SMTP pada `.env` agar email dikirim ke inbox.
