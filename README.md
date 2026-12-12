# Bumalo.ID

Bumalo.ID adalah aplikasi toko online sepatu olahraga dan kasual berbasis Laravel. Website ini melayani katalog produk dan transaksi pelanggan, sementara admin mengelola produk, stok, pesanan, promo, permintaan restock, dan komunikasi pelanggan.

## Gambaran alur bisnis

### Alur pelanggan

1. **Menemukan produk**
   - Pengunjung melihat halaman beranda atau katalog. Slider produk di beranda berjalan otomatis dan menghormati preferensi pengurangan animasi pada perangkat.
   - Katalog menyediakan pencarian serta filter kategori, brand, ukuran, stok tersedia, rentang harga, dan produk diskon. Produk juga dapat diurutkan dan ditampilkan dalam halaman berisi 12 produk.
   - Pengunjung dapat membandingkan maksimal empat produk berdasarkan brand, kategori, harga, rating, dan stok tiap ukuran. Stok disusun dalam matriks ukuran bersama dan harga terendah ditandai. Daftar perbandingan disimpan di session browser.
   - Pengunjung membuka halaman detail untuk melihat foto, harga, stok per ukuran, ulasan, dan produk serupa.
2. **Memilih ukuran**
   - Stok dikelola untuk setiap ukuran; ukuran yang stoknya habis tidak bisa dimasukkan ke keranjang.
   - Panduan ukuran menampilkan perkiraan berdasarkan panjang kaki dan konversi EU/US. Kalkulator mencakup perkiraan anak 18–20,5 cm (EU 29–33) dan dewasa 23–27,5 cm (EU 37–44); hasilnya bersifat umum dan ukuran aktual dapat berbeda antar-merek.
   - Jika ukuran habis, pengunjung mengisi alamat email dan ukuran yang diminati. Permintaan disimpan untuk ditindaklanjuti admin; sistem tidak mengirim email restock otomatis.
3. **Menyusun keranjang**
   - Produk dan jumlah dipilih berdasarkan ukuran.
   - Keranjang dapat diubah atau dikosongkan. Pelanggan dapat memasukkan kode voucher yang masih berlaku.
4. **Checkout**
   - Checkout memerlukan akun pelanggan. Pengunjung dapat mendaftar atau masuk sebelum melanjutkan.
   - Pelanggan mengisi nama, nomor telepon, alamat, catatan, pilihan pengiriman, dan metode pembayaran.
   - Sistem memeriksa ulang harga dan stok saat pesanan dibuat. Pembuatan pesanan dan pengurangan stok dijalankan dalam transaksi database.
5. **Pembayaran dan pemrosesan**
   - Metode pembayaran yang tersedia adalah **COD** dan **transfer bank manual**; website tidak memakai payment gateway.
   - Untuk transfer manual, pelanggan mengunggah bukti pembayaran. Admin memeriksa bukti dan memperbarui status pembayaran.
6. **Pengiriman dan pelacakan**
   - Pelanggan melihat riwayat, status, rincian, dan informasi pengiriman dari halaman pesanan.
   - Admin memasukkan kurir, nomor resi, dan tautan pelacakan HTTPS secara manual. Pelanggan kemudian dapat membuka tautan tersebut.
   - Pesanan berstatus **Menunggu konfirmasi** dapat dibatalkan pelanggan. Jika dibatalkan, stok dikembalikan.
7. **Setelah pembelian**
   - Pelanggan dapat menyimpan produk ke wishlist, mengelola profil dan password, serta memberi rating/ulasan. Ulasan diberi penanda pembelian terverifikasi jika pelanggan memiliki pesanan produk yang tidak dibatalkan.
   - Pengunjung dapat mengirim pesan melalui halaman kontak dan mendaftar newsletter.

### Pilihan pengiriman

| Opsi | Biaya | Perkiraan |
| --- | ---: | --- |
| Ambil di toko, Pekanbaru | Gratis | Siap dalam 2 jam kerja |
| Kurir lokal Pekanbaru | Rp 15.000 | Same day / 1 hari kerja |
| Ekspedisi reguler nasional | Rp 25.000 | 2–5 hari kerja |

Biaya dan estimasi merupakan nilai yang dikonfigurasi aplikasi; admin dapat mengubah implementasinya melalui `app/Services/ShippingService.php`.

### Alur admin

Admin masuk dari `/admin/login`. Area admin dibatasi untuk akun dengan peran `admin`, dan mencakup:

- **Dashboard** — ringkasan operasional toko.
- **Produk** — membuat, mengubah, menonaktifkan, dan menghapus produk; mengelola nama, brand, kategori, foto, harga jual, harga sebelum diskon, serta stok tiap ukuran. Daftar produk dibagi menjadi 10 produk per halaman dan filter tetap diterapkan saat berpindah halaman.
- **Slider beranda** — memilih produk aktif untuk slider otomatis, mengatur urutan, menonaktifkan, mengubah, dan menghapus slide.
- **Pesanan** — mencari dan memfilter pesanan, memperbarui status pesanan/pembayaran, serta memasukkan detail pelacakan. Jika pesanan sudah selesai dan pembayaran lunas, kedua status dikunci; informasi kurir dan pelacakan masih dapat diperbarui.
- **Permintaan restock** — melihat email dan ukuran yang diminta pelanggan, lalu menandai permintaan sebagai telah ditindaklanjuti.
- **Voucher promo** — membuat, mengaktifkan/nonaktifkan, dan menghapus voucher.
- **Pesan pelanggan** — membaca, menandai telah dibaca, dan menghapus pesan kontak.

## Aturan bisnis utama

- Hanya produk aktif yang ditampilkan dan dapat dibeli.
- Tombol aksi utama dilengkapi ikon kontekstual untuk membantu pengguna mengenali fungsinya.
- Harga katalog dan rincian produk menggunakan harga jual. Harga sebelum diskon yang lebih tinggi digunakan untuk menampilkan label dan filter diskon.
- Stok produk merupakan total stok seluruh ukuran; stok setiap ukuran menjadi acuan ketika menambahkan ke keranjang dan checkout.
- Stok diperiksa ulang saat checkout untuk mencegah pembelian melebihi stok atau menggunakan harga yang sudah berubah.
- Voucher dapat berupa potongan persentase atau nominal. Voucher mengikuti masa berlaku, kuota penggunaan, minimum belanja, dan batas maksimum diskon jika diatur.
- Status pesanan: `pending` (menunggu konfirmasi), `confirmed` (diproses), `shipped` (dikirim), `completed` (selesai), dan `cancelled` (dibatalkan).
- Status pembayaran: `pending`, `paid`, atau `refunded`.
- Saat status pesanan `completed` dan pembayaran `paid`, status pesanan maupun pembayaran tidak dapat diubah lagi, baik dari formulir admin maupun melalui request langsung. Detail kurir dan pelacakan tetap dapat diperbarui.
- Permintaan restock hanya untuk ukuran yang memang milik produk dan stoknya habis. Data permintaan hanya dikelola melalui area admin.
- Tautan pelacakan pesanan menerima URL HTTPS agar tautan yang ditampilkan kepada pelanggan menggunakan koneksi aman.

## Bagian aplikasi

| Area | Route utama | Akses |
| --- | --- | --- |
| Beranda dan katalog | `/`, `/products` | Publik |
| Detail produk | `/products/{product}` | Publik |
| Perbandingan produk | `/compare` | Publik |
| Permintaan restock | `POST /products/{product}/stock-alerts` | Publik, dibatasi rate limit |
| Keranjang | `/cart` | Publik |
| Registrasi dan login pelanggan | `/register`, `/login` | Pengunjung |
| Checkout dan pesanan | `/checkout`, `/orders` | Pelanggan masuk |
| Profil dan wishlist | `/profile`, `/wishlist` | Pelanggan masuk |
| Login dan dashboard admin | `/admin/login`, `/admin` | Admin |
| Pengelolaan katalog, slider, dan pesanan | `/admin/products`, `/admin/home-slides`, `/admin/orders` | Admin |
| Permintaan restock admin | `/admin/stock-alerts` | Admin |
| Voucher dan pesan | `/admin/vouchers`, `/admin/messages` | Admin |

Route lengkap berada di `routes/web.php`.

## Teknologi dan struktur kode

- **Backend:** Laravel 13, PHP 8.3+, Eloquent ORM, dan PHPUnit.
- **Tampilan:** Blade; storefront memakai Bootstrap/CSS aplikasi, sedangkan aset proyek dibangun melalui Vite dan Tailwind CSS.
- **Database:** SQLite untuk konfigurasi contoh; MySQL/MariaDB dapat dipilih melalui `.env`.
- `app/Http/Controllers/` — alur HTTP pelanggan dan admin.
- `app/Models/` — entitas produk, ukuran/stok, pesanan, voucher, pengguna, dan ulasan.
- `app/Services/` — perhitungan keranjang, pengiriman, dan voucher.
- `database/migrations/`, `database/factories/`, `database/seeders/` — skema dan data contoh.
- `resources/views/` — halaman storefront, autentikasi, dan dashboard admin.

## Data penting

- **Users** — akun pelanggan dan admin, dibedakan oleh peran.
- **Products** dan **Product sizes** — informasi katalog, harga, harga pembanding, serta stok per ukuran.
- **Carts** — keranjang belanja disimpan di session browser sebelum checkout.
- **Perbandingan produk** — daftar produk yang akan dibandingkan disimpan di session browser, tanpa integrasi eksternal.
- **Slider beranda** — pilihan produk aktif dan urutannya disimpan pada tabel `home_slides`, lalu dikelola admin.
- **Orders** dan **Order items** — snapshot transaksi, item, harga, status, pembayaran, dan pelacakan.
- **Vouchers** — kode promo, jenis/nilai diskon, syarat belanja, masa berlaku, serta batas pemakaian.
- **Stock alerts** — permintaan pemberitahuan ukuran habis dan catatan tindak lanjut admin.
- **Reviews**, **wishlists**, **contact messages**, dan **newsletter subscribers** — fitur pendukung pelanggan.

## Persyaratan dan instalasi lokal

Persyaratan utama: PHP **8.3 atau lebih baru**, Composer, Node.js/npm, dan database yang didukung Laravel. Konfigurasi contoh menggunakan SQLite; MySQL/MariaDB dapat digunakan dengan mengganti pengaturan database pada `.env`.

### Windows PowerShell

Jalankan dari folder proyek:

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
```

Konfigurasi `.env.example` menggunakan SQLite. Untuk SQLite, buat file database bila belum ada:

```powershell
if (-not (Test-Path database\database.sqlite)) { New-Item -ItemType File -Path database\database.sqlite | Out-Null }
```

Jika menggunakan MySQL/MariaDB, buat database terlebih dahulu dan sesuaikan `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, serta `DB_PASSWORD` di `.env`. Setelah konfigurasi database siap:

```powershell
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Buka URL yang ditampilkan oleh `php artisan serve` (biasanya `http://127.0.0.1:8000`). Di Laragon, aplikasi juga dapat dijalankan melalui virtual host Laragon setelah konfigurasi `.env` dan database selesai. Untuk mengembangkan aset, jalankan `npm run dev` di terminal terpisah.

### Database dan seeder

`php artisan migrate --seed` menjalankan migrasi dan `DatabaseSeeder`. Seeder membuat akun dan voucher contoh, memastikan katalog memiliki minimal 100 produk, menambahkan **200 produk demo perbandingan**, serta menyiapkan slide awal dari empat produk aktif pertama. Migrasi juga mengganti nama placeholder produk demo lama tanpa menghapus datanya. Admin dapat mengganti produk, mengatur urutan, menonaktifkan, atau menghapus slide tersebut. Pada database baru, jumlah produk menjadi minimal 300. Seeder demo dapat dijalankan berulang tanpa membuat duplikat.

```powershell
php artisan db:seed --class="Database\Seeders\ProductSeeder" --no-interaction
php artisan db:seed --class="Database\Seeders\ComparisonProductSeeder" --no-interaction
php artisan db:seed --class="Database\Seeders\HomeSlideSeeder" --no-interaction
```

`ProductSeeder` menambah produk bila jumlah katalog belum mencapai 100; `ComparisonProductSeeder` menambahkan 200 produk demo dengan ukuran dan stok per ukuran; `HomeSlideSeeder` menyiapkan slide awal jika belum ada. Jangan gunakan `php artisan migrate:fresh` pada database yang berisi data penting karena perintah tersebut menghapus semua tabel dan data.

### Akun dan voucher contoh

Akun berikut dibuat oleh `DatabaseSeeder` untuk penggunaan lokal:

| Peran | Email | Password awal |
| --- | --- | --- |
| Admin | `admin@bumalo.id` | `AdminBumalo123!` |
| Pelanggan uji | `test@example.com` | `password` |

**Jangan gunakan kredensial contoh di lingkungan produksi.** Ganti password admin atau hapus akun uji sebelum aplikasi dibuka untuk pengguna umum.

Voucher contoh juga tersedia setelah menjalankan seeder:

| Kode | Promo | Minimum belanja |
| --- | --- | ---: |
| `BUMALO10` | Diskon 10%, maksimum Rp 150.000 | Rp 500.000 |
| `LANGKAH50` | Potongan Rp 50.000 | Rp 750.000 |
| `PEKANBARU25` | Potongan Rp 25.000 | Rp 300.000 |

## Pengujian

Jalankan suite tes dengan:

```powershell
php artisan test
```

Konfigurasi PHPUnit saat ini menggunakan database MySQL khusus `laravel_tokobumalo_test`. Siapkan database tes terpisah sebelum menjalankan tes; jangan arahkan konfigurasi tes ke database produksi atau database yang berisi data penting.

## Reset password admin

Gunakan tautan **Lupa password?** di halaman login admin. Secara lokal, mailer `log` menulis tautan reset ke `storage/logs/laravel.log`. Untuk mengirim email sungguhan, konfigurasikan SMTP pada `.env`.
