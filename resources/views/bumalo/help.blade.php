@extends('bumalo.layouts.app')
@section('content')
<main class="container studio">
<small>PUSAT BANTUAN</small><h1>Belanja di Bumalo.</h1>
@foreach([
'Bagaimana memilih ukuran?'=>'Buka panduan ukuran di halaman produk. Pilih ukuran EU untuk melihat jumlah stok aktual.',
'Bagaimana cara membayar?'=>'Toko ini untuk latihan. Pilih COD, unggah gambar contoh untuk transfer manual, atau gunakan tombol simulasi pembayaran instan di halaman pesanan. Jangan kirim uang atau data bank asli.',
'Apa yang terjadi saat waktu pembayaran habis?'=>'Pesanan transfer tanpa bukti dan simulasi yang belum dibayar dibatalkan saat sistem memeriksa tenggat. Stok kembali tersedia.',
'Bagaimana menggunakan voucher?'=>'Salin satu kode dari Promo dan terapkan di keranjang sebelum checkout. Periksa syarat minimum belanja dan tanggal berakhir.',
'Bagaimana mengajukan retur?'=>'Untuk pesanan selesai dan lunas, buka detail pesanan dan tulis alasan pengembalian seluruh barang. Cek keputusan admin di Notifikasi & Alamat.',
'Data apa yang tersimpan?'=>'Akun, alamat, pesanan dan gambar bukti disimpan di komputer yang menjalankan aplikasi. Gunakan data fiktif. Tautan pihak ketiga membutuhkan internet.'
] as $question=>$answer)
<details class="sheet"><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>
@endforeach
<div class="rail"><a href="{{ route('contact') }}">Hubungi toko</a></div></main>
@endsection
