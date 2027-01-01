@extends('bumalo.layouts.app')
@section('content')
<main class="container studio">
<small>PUSAT BANTUAN</small><h1>Belanja di Bumalo.</h1>
@foreach([
'Bagaimana memilih ukuran?'=>'Buka panduan ukuran di halaman produk. Pilih ukuran EU untuk melihat jumlah stok aktual.',
'Bagaimana cara membayar?'=>config('services.store_demo')?'Mode latihan. Gunakan data contoh dan jangan kirim uang asli.':'Pilih metode yang tersedia saat checkout. Ikuti petunjuk di halaman pesanan.',
'Apa yang terjadi saat waktu pembayaran habis?'=>'Pesanan transfer tanpa bukti dan simulasi yang belum dibayar dibatalkan saat sistem memeriksa tenggat. Stok kembali tersedia.',
'Bagaimana menggunakan voucher?'=>'Salin satu kode dari Promo dan terapkan di keranjang sebelum checkout. Periksa syarat minimum belanja dan tanggal berakhir.',
'Bagaimana mengajukan retur?'=>'Untuk pesanan selesai dan lunas, buka detail pesanan dan pilih jumlah yang ingin dikembalikan untuk tiap produk lalu isi alasan. Cek keputusan admin di Notifikasi & Alamat.',
'Data apa yang tersimpan?'=>'Akun, alamat, pesanan dan gambar bukti disimpan di komputer yang menjalankan aplikasi. Tautan pihak ketiga membutuhkan internet.'
] as $question=>$answer)
<details class="sheet"><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>
@endforeach
<div class="rail"><a href="{{ route('contact') }}">Hubungi toko</a></div></main>
@endsection
