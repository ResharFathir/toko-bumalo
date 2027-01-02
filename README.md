<div align="center">

# Bumalo.id

**Toko sepatu olahraga dan kasual dari Pekanbaru**

Pilih sepatu berdasarkan stok ukuran, bandingkan produk, dan pantau pesanan. Tim toko mengelola katalog, pembayaran, pengiriman, dan retur dari satu panel admin.

![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-Templates-24292F)
![Database](https://img.shields.io/badge/Database-MySQL%20%7C%20SQLite-087E8B)
![PHPUnit](https://img.shields.io/badge/PHPUnit-12-3657D6)

[Demo Windows](#demo-windows) · [Instalasi](#instalasi-manual) · [Akun demo](#akun-dan-voucher-demo) · [Pelanggan](#panduan-pelanggan) · [Admin](#panduan-admin) · [Pengujian](#pengujian) · [Solusi masalah](#solusi-masalah)

</div>

![Banner koleksi Bumalo Run Club](public/assets/images/run-club.webp)

## Mulai dari mana?

| Kebutuhan | Panduan |
| --- | --- |
| Mencoba toko di Windows tanpa menyiapkan MySQL | [Demo Windows](#demo-windows) |
| Menjalankan proyek di Laragon, Linux, atau macOS | [Instalasi manual](#instalasi-manual) |
| Memperbarui instalasi yang sudah berisi data | [Pembaruan proyek](#pembaruan-proyek) |
| Memahami bahasa, framework, dan lokasi kode | [Teknologi](#teknologi) dan [struktur proyek](#struktur-proyek) |
| Mengatur ongkir, transaksi, dan layanan eksternal | [Panduan admin](#panduan-admin) dan [konfigurasi layanan](#konfigurasi-layanan) |
| Menyiapkan server publik | [Daftar periksa produksi](#daftar-periksa-produksi) |

## Teknologi

| Bahasa atau alat | Peran di Bumalo.id |
| --- | --- |
| **PHP 8.3+** dan **Laravel 13** | Logika toko, autentikasi, validasi, transaksi, dan notifikasi |
| **Blade** dan **HTML** | Halaman pelanggan, formulir, panel admin, dan faktur |
| **CSS** dan **Bootstrap 4.5.2** | Tata letak responsif toko, kartu produk, dan komponen formulir |
| **JavaScript** | Pencarian langsung, Lihat Cepat, galeri, penghitung waktu promo, dan ringkasan ongkir |
| **SQL**, **MySQL** atau **SQLite** | Penyimpanan data melalui Eloquent dan Laravel Query Builder |
| **Composer 2** dan **Artisan** | Dependensi PHP, migrasi, data contoh, dan tugas terjadwal |
| **Node.js**, **npm**, **Vite 8**, **Tailwind CSS 4** | Pengembangan dan kompilasi aset di `resources/css` dan `resources/js` |
| **PHPUnit 12** dan **Laravel Pint** | Pengujian otomatis dan pemeriksaan format kode PHP |

Halaman toko dan admin memuat aset utama langsung dari `public/`. Demo dapat berjalan tanpa npm. Versi dependensi tercantum di [composer.json](composer.json), [composer.lock](composer.lock) dan [package.json](package.json).

## Demo Windows

Gunakan cara ini untuk mencoba aplikasi pada database SQLite tersendiri. Siapkan PHP 8.3 atau lebih baru, Composer 2, dan ekstensi `pdo_sqlite`. Di Laragon, buka **Terminal** dari menu Laragon agar PHP yang dipilih tersedia di terminal.

Jika proyek sudah ada di komputer, langsung buka foldernya di PowerShell. Untuk unduhan pertama, jalankan dua perintah berikut.

```powershell
git clone https://github.com/ResharFathir/toko-bumalo.git
Set-Location toko-bumalo
```

Dari folder yang berisi `artisan`, jalankan perintah berikut.

```powershell
php -v
composer -V
composer install
php artisan config:clear
.\jalankan-demo.bat
```

Buka [toko demo](http://127.0.0.1:8765) atau [login admin demo](http://127.0.0.1:8765/admin/login). Tekan `Ctrl+C` untuk menghentikan server. Untuk menjalankannya lagi, cukup gunakan `.\jalankan-demo.bat`.

[Peluncur demo](jalankan-demo.bat) membuat `.env` beserta kunci aplikasi jika berkasnya belum ada, menyiapkan tautan penyimpanan, lalu menjalankan server di port `8765`. Jika `database/bumalo-demo.sqlite` belum ada, skrip membuatnya dan mengisi data contoh. Pada pemakaian berikutnya, skrip hanya menjalankan migrasi yang tertunda.

> [!IMPORTANT]
> Peluncur mengatur koneksi SQLite untuk proses demo saja. Perintah Artisan di terminal lain akan mengikuti konfigurasi terminal tersebut dan `.env`. Jika `.env` sudah ada, pastikan `APP_KEY` terisi dan periksa konfigurasi email serta pembayaran sebelum mencoba transaksi.

## Akun dan voucher demo

Pada database baru, `migrate --seed` menghasilkan **300 produk, 4 produk pilihan, 3 banner, 3 voucher, dan 2 akun**. Nama, foto, harga, dan stok contoh digunakan untuk mencoba alur toko. Sebagian foto hanya mewakili merek dan belum tentu sesuai model atau warna barang.

| Peran | Halaman | Email | Kata sandi awal |
| --- | --- | --- | --- |
| Pelanggan | `/login` | `test@example.com` | `password` |
| Admin | `/admin/login` | `admin@bumalo.id` | `AdminBumalo123!` |

> [!WARNING]
> Gunakan akun ini hanya di lingkungan lokal. Jangan melakukan transfer uang ke rekening contoh. Gunakan dua profil browser terpisah untuk mencoba peran pelanggan dan admin secara bersamaan.

| Kode | Potongan | Minimum belanja |
| --- | --- | ---: |
| `BUMALO10` | 10% hingga Rp150.000 | Rp500.000 |
| `LANGKAH50` | Rp50.000 | Rp750.000 |
| `PEKANBARU25` | Rp25.000 | Rp300.000 |

**Coba satu transaksi.** Masuk sebagai pelanggan, pilih produk dengan stok tersedia, lalu masukkan ke keranjang. Jika subtotal Rp600.000, gunakan `BUMALO10` dan pilih **Ambil di Toko**. Total yang diharapkan Rp540.000. Pilih **COD**, buat pesanan, lalu cari nomor pesanan itu di **Admin → Pesanan**.

## Instalasi manual

### 1. Siapkan lingkungan

Gunakan PHP versi 8.3 atau lebih baru dalam seri 8.x, Composer 2, dan salah satu driver PDO. Periksa PHP yang dipakai terminal melalui perintah berikut.

```sh
php -v
php --ini
php -m
composer -V
composer install
composer check-platform-reqs
```

Pastikan `pdo_sqlite` atau `pdo_mysql` aktif sesuai database pilihan. Ekstensi `fileinfo` digunakan untuk validasi unggahan. Jika memakai Laragon, periksa juga versi PHP yang digunakan web server.

### 2. Buat konfigurasi lokal

Jalankan salah satu blok sesuai terminal. Perintah ini mempertahankan `.env` yang sudah ada.

**Windows PowerShell**

```powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
```

**Linux atau macOS**

```sh
test -f .env || cp .env.example .env
```

Atur nilai berikut dalam `.env`. Lihat [.env.example](.env.example) untuk daftar lainnya.

```dotenv
APP_NAME="Bumalo.id"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
STORE_DEMO=true
MAIL_MAILER=log
```

Jika `APP_KEY` masih kosong, jalankan `php artisan key:generate` **sekali**. Pertahankan kunci lama saat memperbarui instalasi karena data terenkripsi bergantung padanya.

### 3. Pilih satu database

<details open>
<summary><strong>SQLite untuk pengembangan lokal</strong></summary>

Gunakan `DB_CONNECTION=sqlite`. Biarkan `DB_DATABASE` tidak didefinisikan agar Laravel memakai `database/database.sqlite`. Hapus konfigurasi `DB_URL` lama bila ada. Buat berkas jika belum tersedia.

```powershell
# Windows PowerShell
if (-not (Test-Path database\database.sqlite)) { New-Item -ItemType File -Path database\database.sqlite | Out-Null }
```

```sh
# Linux atau macOS
touch database/database.sqlite
```

Database ini terpisah dari `database/bumalo-demo.sqlite` milik peluncur Windows.

</details>

<details>
<summary><strong>MySQL dengan Laragon</strong></summary>

Jalankan MySQL dari Laragon. Buat database melalui HeidiSQL, phpMyAdmin, atau klien MySQL.

```sql
CREATE DATABASE IF NOT EXISTS laravel_tokobumalo
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Sesuaikan nama pengguna, kata sandi, dan port dengan server lokal. Kosongkan `DB_URL` jika sebelumnya diatur.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_tokobumalo
DB_USERNAME=root
DB_PASSWORD=
```

Jika memakai virtual host Laragon, arahkan *document root* ke folder `public/` dan sesuaikan `APP_URL` dengan alamat virtual host. Gunakan akun database khusus saat menyiapkan produksi.

</details>

### 4. Siapkan tabel dan jalankan toko

Jalankan blok ini untuk **database lokal baru** yang ingin diisi data demo.

```sh
php artisan config:clear
php artisan migrate --seed
php artisan storage:link
php artisan serve --host=127.0.0.1 --port=8000
```

Buka [beranda](http://127.0.0.1:8000), [katalog](http://127.0.0.1:8000/products), atau [panel admin](http://127.0.0.1:8000/admin/login). Jika menggunakan virtual host, buka alamat yang sudah dikonfigurasi dan lewati `artisan serve`.

### 5. Kembangkan aset bila diperlukan

Jika mengubah berkas masukan di [vite.config.js](vite.config.js), pasang Node.js dan npm yang kompatibel dengan Vite 8. Gunakan terminal terpisah.

```sh
npm install
npm run dev
```

Untuk menghasilkan aset siap distribusi, jalankan `npm run build`. Perubahan langsung pada `public/assets/css/studio.css` atau `public/assets/css/admin-workspace.css` cukup diperiksa dengan memuat ulang halaman.

## Pembaruan proyek

Cadangkan database, `.env`, dan berkas unggahan sebelum memperbarui kode. Setelah kode terbaru tersedia, jalankan dari folder proyek.

```sh
composer install
php artisan config:clear
php artisan migrate:status
php artisan migrate
```

Periksa kembali koneksi database sebelum menjalankan migrasi. Untuk demo Windows, gunakan peluncur demo agar migrasi masuk ke berkas SQLite yang benar.

> [!CAUTION]
> `migrate:fresh` menghapus tabel. Menjalankan ulang seeder bisa menimpa harga, stok, deskripsi, dan voucher yang sudah diedit. Hindari `composer setup` pada instalasi lama karena skrip tersebut juga menjalankan `key:generate` dan `migrate --force`.

## Panduan pelanggan

| Halaman | Cara menggunakan |
| --- | --- |
| `/products` dan `/brand/{brand}` | Ketik nama atau merek, gunakan filter ukuran, olahraga, harga, dan stok. Buka **Lihat Cepat** untuk memilih ukuran tanpa meninggalkan katalog. |
| `/products/{product}` | Lihat galeri, varian warna, panduan ukuran, stok, dan ulasan. Daftarkan email untuk ukuran yang habis. |
| `/compare` dan `/wishlist` | Bandingkan maksimal empat produk dalam satu sesi. Masuk untuk menyimpan produk favorit. |
| `/cart` dan `/checkout` | Gunakan keranjang untuk beberapa produk dan voucher. **Beli Sekarang** hanya memproses pilihan saat ini. Keranjang dan vouchernya tetap tersimpan. |
| `/orders` | Buka rincian untuk melihat pembayaran, mengunduh faktur melalui cetak PDF, melacak pesanan, atau membeli lagi. |
| `/akun` dan `/profile` | Kelola buku alamat, pantauan stok, profil, dan kata sandi. |
| `/pemulihan` | Minta tautan pemulihan akun pelanggan melalui email atau masukkan kode dari admin. |
| `/promo`, `/bantuan`, `/contact` | Lihat promo, panduan belanja, dan formulir kontak. |

Ganti `{brand}` dengan nama merek seperti `Nike` dan `{product}` dengan ID produk. Checkout memerlukan akun pelanggan. Saat pesanan dibuat, aplikasi memeriksa kembali harga, stok ukuran, diskon, dan ongkir. Jika nilainya berubah, periksa ulang total sebelum melanjutkan.

### Pengiriman dan ongkir

| Metode | Tarif awal | Ketentuan |
| --- | ---: | --- |
| Ambil di toko | Gratis | Lokasi di Pekanbaru. Alamat pengiriman boleh kosong. |
| Kurir lokal | Rp15.000 | Alamat harus mencantumkan Pekanbaru. |
| Reguler nasional | Rp25.000 | Isi alamat dan kode pos lima digit. Tarif khusus wilayah dapat berlaku. |

Admin dapat mengganti tarif melalui **Sistem → Pengaturan**. Tarif reguler dihitung dari pengaturan toko. Masukkan satu awalan kode pos dan tarif rupiah per baris.

```text
28=26000
281=12500
```

Kode pos `28111` memakai tarif Rp12.500 karena awalan `281` paling spesifik. Kode `28222` memakai Rp26.000. Tujuan di luar kedua awalan mengikuti tarif reguler.

## Panduan admin

Masuk melalui `/admin/login`. Gunakan tombol menu di kiri atas untuk membuka navigasi.

| Menu | Lokasi | Fungsi |
| --- | --- | --- |
| Ringkasan | `/admin` | Pantau penjualan, stok, dan pesanan yang perlu ditindaklanjuti. |
| Produk | `/admin/products` | Atur katalog, varian warna, stok ukuran, galeri, dan Flash Sale. |
| Stok & katalog | `/admin/operasional/stok` | Tinjau stok rendah serta perbarui merek dan kategori. |
| Permintaan stok | `/admin/stock-alerts` | Tinjau permintaan pelanggan berdasarkan produk dan ukuran. |
| Banner utama | `/admin/banners` | Atur gambar, judul, tombol, urutan, dan jadwal kampanye. |
| Produk pilihan | `/admin/home-slides` | Tentukan produk aktif yang tampil di slider beranda. |
| Voucher | `/admin/vouchers` | Atur diskon nominal atau persentase, minimum belanja, batas penggunaan, dan masa berlaku. |
| Pesanan | `/admin/orders` | Cari nomor pesanan, nama, atau telepon. Saring verifikasi transfer, retur, dan refund. |
| Laporan penjualan | `/admin/operasional/laporan` | Pilih rentang tanggal, periksa penjualan bersih, lalu ekspor CSV atau cetak. |
| Akun pelanggan | `/admin/operasional/pelanggan` | Kelola akses pelanggan dan terbitkan kode pemulihan setelah memeriksa identitas. |
| Pesan masuk | `/admin/messages` | Baca dan tandai pesan kontak. |
| Ulasan dan newsletter | `/admin/operasional/ulasan` dan `/admin/operasional/langganan` | Moderasi ulasan dan lihat pelanggan yang berlangganan. |
| Log aktivitas | `/admin/operasional/aktivitas` | Tinjau riwayat tindakan toko. |
| Pengaturan | `/admin/operasional/pengaturan` | Atur rekening, batas waktu bayar, dan tarif pengiriman. |

### Menambahkan produk dan varian

1. Buka **Produk → Tambah produk**. Isi nama, merek, kategori, deskripsi, harga, dan jenis olahraga.
2. Tambahkan hingga 20 ukuran berbeda beserta stok masing-masing. Stok total mengikuti jumlah stok ukuran. Gunakan nol untuk ukuran yang habis.
3. Unggah foto utama dan hingga enam foto galeri. Format yang diterima JPG, PNG, atau WebP, maksimal 4 MB per foto.
4. Untuk varian, isi kode model dan warna. Simpan, lalu gunakan **+ Warna** dengan merek dan kode model yang sama. Setiap warna memiliki SKU, foto, dan stok sendiri.
5. Aktifkan produk dan periksa tampilan, pilihan ukuran, serta harga di katalog.

**Unggah foto sekaligus.** Buka **Produk → Unggah foto utama berdasarkan SKU**. Beri nama berkas sesuai SKU, misalnya `BM-00042.jpg`. Pilih maksimal 20 berkas berbeda. Gunakan **Edit** untuk mengganti foto toko yang sudah diunggah.

**Lengkapi kategori sekaligus.** Aktifkan filter **Belum ada kategori olahraga**, terapkan filter, pilih produk di halaman tersebut, lalu pilih olahraga dan klik **Terapkan ke pilihan**.

### Menjadwalkan promosi

- **Flash Sale** — Di formulir produk, masukkan harga promo di bawah harga jual, waktu mulai, dan waktu selesai dalam WIB. Setelah promo berakhir, harga jual normal berlaku lagi.
- **Harga pembanding** — Isi dengan nilai yang lebih tinggi dari harga jual jika ingin menampilkan harga awal yang dicoret.
- **Banner utama** — Unggah gambar maksimal 5 MB. Isi dua baris judul, masing-masing maksimal 14 karakter, dan tautan internal seperti `/products?flash=1`. Aktifkan banner dan tentukan jadwal WIB jika diperlukan.
- **Terlaris** — Daftar dihitung dari jumlah barang pada pesanan selesai dan lunas setelah memperhitungkan retur. Bagian beranda muncul jika ada produk yang memenuhi syarat dan masih tersedia.

### Memproses pesanan dan retur

1. Buka **Pesanan**, lalu periksa barang, ukuran, penerima, dan metode pembayaran.
2. Untuk transfer manual, periksa bukti dan mutasi rekening sebelum menandai **Lunas**. Jika bukti ditolak, isi alasannya. Untuk Midtrans, gunakan hasil verifikasi sistem.
3. Ubah status menjadi **Diproses**. Untuk pengiriman, masukkan kurir, nomor resi, dan URL pelacakan HTTPS. Pilih **Dikirim** atau **Siap diambil** sesuai metode pengiriman.
4. Tandai pesanan **Selesai** setelah barang diterima dan pembayaran lunas. Status pesanan selesai dan lunas dikunci.
5. Pelanggan bisa membatalkan pesanan yang masih menunggu konfirmasi. Pembatalan mengembalikan stok. Jika pesanan sudah dibayar, admin perlu menyelesaikan pengembalian dana.
6. Pelanggan dapat mengajukan retur satu kali untuk sebagian atau seluruh barang dari pesanan selesai dan lunas. Diskon diperhitungkan secara proporsional. Ongkir dikembalikan untuk retur penuh.

> [!IMPORTANT]
> Tombol konfirmasi refund mencatat penyelesaian di aplikasi. Proses pengembalian uang melalui kanal pembayaran yang sesuai terlebih dahulu. Untuk retur, pastikan barang sudah diterima sebelum mengonfirmasi agar stok kembali sesuai jumlah barang.

## Konfigurasi layanan

Setelah mengedit `.env` di lingkungan lokal, jalankan `php artisan config:clear`. Mulai ulang proses server dan penjadwal jika masih memakai nilai lama.

### Pembayaran

| Metode | Aktivasi |
| --- | --- |
| COD | Tersedia secara bawaan. |
| Transfer manual | Atur rekening melalui pengaturan admin. Di luar mode demo, rekening yang masih bertanda `demo` tidak ditampilkan sebagai pilihan transfer. |
| Simulasi | Gunakan `STORE_DEMO=true` di lingkungan lokal. Simulasi dinonaktifkan pada lingkungan produksi. |
| Midtrans Snap | Isi server key sesuai lingkungan. Uji dengan sandbox sebelum mengaktifkan produksi. |

Contoh konfigurasi sandbox di `.env` lokal.

```dotenv
MIDTRANS_SERVER_KEY=
MIDTRANS_PRODUCTION=false
```

Isi nilai kosong dengan server key sandbox milik toko. Konfigurasikan alamat notifikasi pembayaran ke `https://domain-toko.example/payments/midtrans/notification` dengan domain HTTPS toko yang bisa dijangkau dari luar. Aplikasi mengecek status transaksi ke Midtrans sebelum memperbarui pembayaran. Pelanggan juga bisa memilih **Cek pembayaran** di rincian pesanan.

Untuk produksi, gunakan pasangan server key produksi dan `MIDTRANS_PRODUCTION=true`. Simpan kredensial hanya di lingkungan server. Detail implementasi tersedia di [PaymentController](app/Http/Controllers/PaymentController.php).

### Email dan pemberitahuan stok

Dengan `MAIL_MAILER=log`, pesan ditulis ke log lokal, biasanya `storage/logs/laravel.log`. Untuk pengiriman sungguhan, isi konfigurasi SMTP dari penyedia email.

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS="toko@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

Uji pemulihan melalui `/pemulihan` dengan akun pelanggan aktif. Untuk menguji notifikasi stok, daftarkan email pada ukuran habis, lalu tambah stok ukuran tersebut di panel admin. Periksa log atau kotak masuk sesuai mailer. Fitur pemulihan mandiri ini khusus pelanggan.

### Penjadwal Laravel

Periksa [jadwal aplikasi](routes/console.php) dan jalankan penjadwal di terminal kedua yang terhubung ke database toko yang sama.

```sh
php artisan schedule:list
php artisan schedule:work
```

- Setiap menit, aplikasi memeriksa pesanan non-COD yang melewati batas pembayaran dan memenuhi syarat pembatalan.
- Setiap lima menit, aplikasi memeriksa permintaan notifikasi yang belum terkirim untuk ukuran yang tersedia kembali.

Jika memakai peluncur demo Windows, gunakan terminal PowerShell baru di folder proyek dan arahkan penjadwal ke database demo.

```powershell
$env:DB_CONNECTION = 'sqlite'
$env:DB_DATABASE = (Resolve-Path database/bumalo-demo.sqlite).Path
$env:DB_URL = '(null)'
$env:APP_URL = 'http://127.0.0.1:8765'
php -d variables_order=EGPCS artisan schedule:work
```

Jika ekstensi SQLite belum aktif, tambahkan `-d extension=pdo_sqlite` setelah `php`. Tutup terminal tersebut setelah selesai agar variabel demo tidak terbawa ke perintah lain.

## Pengujian

> [!WARNING]
> Tes dapat membuat ulang tabel. Gunakan database khusus pengujian. Pastikan tidak ada konfigurasi produksi yang tersimpan di cache dan periksa variabel database di terminal sebelum menjalankan tes.

### SQLite di memori

Jalankan di terminal baru dari folder proyek. Perubahan variabel berikut hanya berlaku untuk sesi terminal itu.

```powershell
# Windows PowerShell
php artisan config:clear
$env:DB_CONNECTION = 'sqlite'
$env:DB_DATABASE = ':memory:'
$env:DB_URL = '(null)'
$env:CACHE_STORE = 'array'
php -d variables_order=EGPCS vendor/bin/phpunit --do-not-cache-result
```

Jika `pdo_sqlite` tersedia sebagai modul tetapi belum aktif di `php.ini`, ganti perintah terakhir dengan perintah berikut.

```powershell
php -d variables_order=EGPCS -d extension=pdo_sqlite vendor/bin/phpunit --do-not-cache-result
```

Untuk Linux atau macOS dengan `pdo_sqlite` aktif, gunakan perintah berikut.

```sh
php artisan config:clear
DB_CONNECTION=sqlite DB_DATABASE=:memory: DB_URL='(null)' CACHE_STORE=array php -d variables_order=EGPCS vendor/bin/phpunit --do-not-cache-result
```

### MySQL khusus pengujian

[phpunit.xml](phpunit.xml) mengarah ke `laravel_tokobumalo_test` di `127.0.0.1:3306`. Buat database kosong tersebut dan periksa kredensial tes. Gunakan terminal baru tanpa variabel demo atau SQLite.

```sh
php artisan test
php artisan test --filter=ShopExpansionTest
php artisan test --filter=ComparisonProductSeederTest
```

Tes mencakup stok ukuran, keranjang, voucher, checkout, pengiriman, akses admin, promo, dan retur. Pengujian Midtrans memakai respons simulasi sehingga tetap perlu pengujian sandbox sebelum menerima pembayaran nyata.

### Pemeriksaan kode

```sh
php vendor/bin/pint --test
php artisan route:list --except-vendor
php artisan migrate:status
```

Gunakan `php vendor/bin/pint --dirty` bila ingin memformat berkas PHP yang berubah.

## Struktur proyek

| Lokasi | Isi |
| --- | --- |
| [app/Http/Controllers](app/Http/Controllers) | Alur pelanggan, katalog, checkout, dan pembayaran |
| [app/Http/Controllers/Admin](app/Http/Controllers/Admin) | Pengelolaan toko dan transaksi |
| [app/Http/Requests](app/Http/Requests) | Validasi input formulir |
| [app/Models](app/Models) | Model produk, ukuran, pelanggan, pesanan, dan relasi |
| [app/Services](app/Services) | Keranjang, ongkir, voucher, stok, dan deskripsi katalog |
| [app/Notifications](app/Notifications) | Pemberitahuan ketersediaan ukuran |
| [database/migrations](database/migrations) | Perubahan skema database |
| [database/seeders](database/seeders) dan [database/factories](database/factories) | Pembuatan akun, produk, voucher, dan data uji |
| [resources/views/bumalo](resources/views/bumalo) | Halaman toko dan komponen pelanggan |
| [resources/views/admin](resources/views/admin) dan [resources/views/auth](resources/views/auth) | Panel admin dan autentikasi |
| [studio.css](public/assets/css/studio.css) dan [admin-workspace.css](public/assets/css/admin-workspace.css) | Tampilan toko dan ruang kerja admin |
| [routes/web.php](routes/web.php) dan [routes/console.php](routes/console.php) | Rute HTTP dan tugas terjadwal |
| [tests/Feature](tests/Feature) | Skenario pengujian fitur |

Keranjang dan perbandingan menggunakan sesi. Pesanan menyimpan salinan nama, harga, ukuran, dan jumlah saat transaksi. Foto unggahan publik berada di `storage/app/public`. Bukti transfer disimpan secara privat dan diakses melalui rute yang memeriksa hak pengguna.

## Daftar periksa produksi

- [ ] Cadangkan database dan penyimpanan. Siapkan database produksi terpisah dengan kredensial khusus.
- [ ] Atur `APP_ENV=production`, `APP_DEBUG=false`, `STORE_DEMO=false` dan `APP_URL` sesuai domain HTTPS. Simpan `APP_KEY` dengan aman.
- [ ] Arahkan web server ke `public/`. Pastikan proses aplikasi dapat menulis ke `storage/` dan `bootstrap/cache/`.
- [ ] Jalankan `composer install --no-dev --optimize-autoloader`. Bangun aset Vite jika digunakan dalam deployment.
- [ ] Sesudah memeriksa koneksi dan cadangan, jalankan `php artisan migrate --force` tanpa seeder demo. Buat tautan `php artisan storage:link` jika belum tersedia.
- [ ] Siapkan admin khusus toko melalui pengelola server. Pastikan akun, voucher, rekening, banner, dan data produk demo tidak digunakan untuk transaksi nyata.
- [ ] Periksa foto setiap SKU, warna, stok ukuran, harga, alamat toko, tarif kirim, dan batas pembayaran.
- [ ] Uji SMTP, pemulihan pelanggan, dan notifikasi stok. Jika menggunakan Midtrans, periksa kredensial dan URL notifikasi pembayaran.
- [ ] Jadwalkan `php artisan schedule:run` setiap menit dari direktori proyek. Periksa jadwal dengan `php artisan schedule:list`.
- [ ] Uji alur pembelian, pengurangan stok, pembatalan, dan akses ke bukti pembayaran sebelum membuka toko.

## Solusi masalah

| Gejala | Langkah pemeriksaan |
| --- | --- |
| `php` atau `composer` tidak dikenali | Buka terminal Laragon atau periksa `PATH`. Jalankan `php -v` dan `composer -V`. |
| `vendor/autoload.php` tidak ditemukan | Pastikan terminal berada di folder yang memuat `composer.json`, lalu jalankan `composer install`. |
| `No application encryption key` | Periksa `.env`. Buat kunci hanya untuk instalasi baru. Untuk instalasi lama, pulihkan kunci yang digunakan sebelumnya. |
| `could not find driver` | Periksa `php --ini` dan `php -m`. Aktifkan driver PDO sesuai database, lalu mulai ulang proses PHP. |
| `SQLSTATE[HY000] [2002]` | Periksa apakah MySQL berjalan, lalu cocokkan host dan port di `.env`. Cache berbasis database juga memerlukan koneksi saat memeriksa jadwal. |
| Tabel `sessions`, `cache`, atau `products` hilang | Pastikan database tujuan benar. Jalankan `php artisan migrate:status` lalu `php artisan migrate` jika ada migrasi tertunda. |
| Data berbeda antara port 8000 dan 8765 | Bandingkan `DB_DATABASE` di `.env` dengan `database/bumalo-demo.sqlite` yang digunakan peluncur. |
| Foto unggahan tidak muncul | Pastikan berkas ada di `storage/app/public` dan tautan `public/storage` mengarah ke folder tersebut. Jalankan `php artisan storage:link` bila belum ada. |
| Unggahan besar ditolak | Periksa ukuran per berkas dan batas PHP `upload_max_filesize`, `post_max_size`, serta `max_file_uploads`. |
| Email belum diterima | Periksa `MAIL_MAILER`, log aplikasi, konfigurasi SMTP, stok ukuran, dan penjadwal. |
| Flash Sale atau banner belum tampil | Periksa status aktif, stok produk, harga promo, dan rentang waktu WIB. |
| Perubahan konfigurasi belum terlihat | Jalankan `php artisan config:clear` dan mulai ulang proses terkait. Untuk Blade, jalankan `php artisan view:clear`. |
| Port 8000 digunakan aplikasi lain | Jalankan `php artisan serve --port=8001` dan sesuaikan `APP_URL` dengan alamat baru. |

[Kembali ke atas](#bumaloid)
