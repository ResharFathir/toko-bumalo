@extends('admin.layouts.app')

@section('title', 'Kelola produk')
@section('heading', 'Kelola produk')

@section('content')
    <div class="admin-page-head">
        <div><h2>Katalog produk</h2><p>Cari, saring, dan perbarui stok sepatu Bumalo.</p></div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">＋ Tambah produk</a>
    </div>

    <form method="GET" action="{{ route('admin.products.index') }}" class="card admin-filter-card">
        <div class="filter-grid">
            <label class="filter-field filter-search">Pencarian
                <input class="form-control admin-input" type="search" name="q" value="{{ request('q') }}" placeholder="Nama, brand, kategori...">
            </label>
            <label class="filter-field">Kategori
                <select class="form-control admin-input" name="category"><option value="">Semua kategori</option>@foreach ($categories as $category)<option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>@endforeach</select>
            </label>
            <label class="filter-field">Kondisi stok
                <select class="form-control admin-input" name="stock"><option value="">Semua stok</option><option value="available" @selected(request('stock') === 'available')>Tersedia (&gt; 5)</option><option value="low" @selected(request('stock') === 'low')>Menipis (1–5)</option><option value="out" @selected(request('stock') === 'out')>Habis</option></select>
            </label>
            <div class="filter-actions"><button class="btn btn-primary" type="submit">Terapkan</button><a class="btn btn-subtle-neutral" href="{{ route('admin.products.index') }}">Reset</a></div>
        </div>
    </form>

    <section class="card admin-section">
        <div class="table-summary"><h3>{{ $products->total() }} produk</h3><span>Halaman {{ $products->currentPage() }} dari {{ max(1, $products->lastPage()) }}</span></div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>Produk</th><th>Brand & kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($products as $product)
                        @php($imageUrl = $product->image ? (str_starts_with($product->image, 'assets/') ? asset($product->image) : asset('storage/'.$product->image)) : asset('assets/images/men-01.jpg'))
                        <tr>
                            <td><div class="product-primary"><img class="product-thumb" src="{{ $imageUrl }}" alt="{{ $product->name }}"><div><p class="font-medium text-default">{{ $product->name }}</p><p class="text-xs text-subtle">SKU BM-{{ str_pad((string) $product->id, 5, '0', STR_PAD_LEFT) }}</p></div></div></td>
                            <td><span class="block text-default">{{ $product->brand }}</span><span class="text-xs text-subtle">{{ $product->category }}</span></td>
                            <td>Rp {{ number_format((float) $product->price, 0, ',', '.') }}</td>
                            <td><span class="block">{{ $product->stock }} pasang</span>@if ($product->sizeStocks->isNotEmpty())<span class="block text-xs text-subtle">{{ $product->sizeStocks->map(fn ($sizeStock) => $sizeStock->size.': '.$sizeStock->stock)->implode(' · ') }}</span>@endif</td>
                            <td><span class="badge {{ $product->is_active ? 'badge-subtle-success' : 'badge-subtle-warning' }}">{{ $product->is_active ? 'Aktif' : 'Disembunyikan' }}</span></td>
                            <td><div class="product-actions"><a class="btn btn-subtle-neutral" href="{{ route('admin.products.edit', $product) }}">Edit</a><form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk {{ $product->name }}?')">@csrf @method('DELETE')<button class="btn btn-subtle-neutral text-danger" type="submit">Hapus</button></form></div></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty-state"><strong>Produk tidak ditemukan</strong><br><span>Coba ubah kata kunci atau filter yang dipilih.</span></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($products->hasPages())<div class="admin-pagination">{{ $products->links() }}</div>@endif
    </section>
@endsection
