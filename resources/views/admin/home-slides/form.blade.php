@extends('admin.layouts.app')

@section('title', $slide->exists ? 'Edit slide beranda' : 'Tambah slide beranda')
@section('heading', $slide->exists ? 'Edit slide beranda' : 'Tambah slide beranda')

@section('content')
    <div class="form-page-head">
        <a href="{{ route('admin.home-slides.index') }}" class="text-sm text-primary no-underline">← Kembali ke slider beranda</a>
        <h2>{{ $slide->exists ? 'Perbarui slide' : 'Slide baru' }}</h2>
        <p>Foto dan nama slide mengikuti produk yang dipilih.</p>
    </div>
    @if ($errors->any())<div class="notice mb-6 text-sm text-danger">{{ $errors->first() }}</div>@endif
    @if ($products->isEmpty())<div class="notice mb-6 text-sm">Belum ada produk aktif. Aktifkan produk terlebih dahulu sebelum membuat slide.</div>@endif

    <form method="POST" action="{{ $slide->exists ? route('admin.home-slides.update', $slide) : route('admin.home-slides.store') }}" class="card form-card">
        @csrf
        @if ($slide->exists) @method('PUT') @endif
        <div class="product-form-grid">
            <label class="product-field field-wide">Produk
                <select class="form-control admin-input" name="product_id" required @disabled($products->isEmpty())>
                    <option value="">Pilih produk aktif</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" @selected((string) old('product_id', $slide->product_id) === (string) $product->id)>{{ $product->name }} · {{ $product->brand }} · {{ $product->category }}</option>
                    @endforeach
                </select>
                <span class="field-help">Foto pada slider otomatis menggunakan foto produk.</span>
            </label>
            <label class="product-field">Urutan tampil
                <input class="form-control admin-input" type="number" name="sort_order" value="{{ old('sort_order', $slide->exists ? $slide->sort_order : 1) }}" min="0" max="1000000" required>
                <span class="field-help">Angka lebih kecil ditampilkan lebih dahulu.</span>
            </label>
            <label class="product-field product-visible">
                <span><input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', $slide->exists ? $slide->is_active : true))> Tampilkan slide di beranda</span>
            </label>
        </div>
        <div class="product-form-footer">
            <a href="{{ route('admin.home-slides.index') }}" class="btn btn-subtle-neutral">Batal</a>
            <button class="btn btn-primary" type="submit" @disabled($products->isEmpty())>{{ $slide->exists ? 'Simpan perubahan' : 'Simpan slide' }}</button>
        </div>
    </form>
@endsection
