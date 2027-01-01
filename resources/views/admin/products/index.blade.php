@extends('admin.layouts.app')

@section('title', 'Kelola produk')
@section('heading', 'Kelola produk')

@section('content')
    <div class="admin-page-head">
        <div><h2>Katalog produk</h2><p>Cari, saring, dan perbarui stok sepatu Bumalo.</p></div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">＋ Tambah produk</a>
    </div>

    @if($errors->any())<p class="notice text-danger">{{ $errors->first() }}</p>@endif
    <details class="card" style="margin:16px 0;padding:16px">
        <summary style="cursor:pointer">Unggah foto utama berdasarkan SKU</summary>
        <form method="post" enctype="multipart/form-data" action="{{ route('admin.products.photos') }}">
            @csrf
            <p>Gunakan nama file sesuai SKU, misalnya BM-00042.jpg. Pilih hingga 20 foto JPG, PNG, atau WebP, maksimal 4 MB per foto. Foto unggahan toko yang sudah ada tetap dilindungi.</p>
            <input type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp" required>
            <button class="btn btn-primary">Pasang foto</button>
        </form>
    </details>
    <form method="GET" action="{{ route('admin.products.index') }}" class="card admin-filter-card">
        <div class="filter-grid">
            <label class="filter-field filter-search">Pencarian
                <input class="form-control admin-input" type="search" name="q" value="{{ request('q') }}" placeholder="Nama, SKU, brand, kategori...">
            </label>
            <label class="filter-field">Kategori
                <select class="form-control admin-input" name="category"><option value="">Semua kategori</option>@foreach ($categories as $category)<option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>@endforeach</select>
            </label>
            <label class="filter-field">Kondisi stok
                <select class="form-control admin-input" name="stock"><option value="">Semua stok</option><option value="available" @selected(request('stock') === 'available')>Tersedia (&gt; 5)</option><option value="low" @selected(request('stock') === 'low')>Menipis (1–5)</option><option value="out" @selected(request('stock') === 'out')>Habis</option></select>
            </label>
            <div class="filter-actions"><button class="btn btn-primary" type="submit">Terapkan</button><a class="btn btn-subtle-neutral" href="{{ route('admin.products.index') }}">Reset</a></div>
        </div>
        <div class="filter-toggles">
            <label><input type="checkbox" name="needs_photo" value="1" @checked(request()->boolean('needs_photo'))> Belum ada unggahan foto toko</label>
            <label><input type="checkbox" name="needs_sport" value="1" @checked(request()->boolean('needs_sport'))> Belum ada kategori olahraga</label>
            <label><input type="checkbox" name="flash" value="1" @checked(request()->boolean('flash'))> Memiliki jadwal Flash Sale</label>
        </div>
    </form>

    <section class="card admin-section">
        <div class="table-summary"><h3>{{ $products->total() }} produk</h3><span>Halaman {{ $products->currentPage() }} dari {{ max(1, $products->lastPage()) }}</span></div>
        @if(request()->boolean('needs_sport') && $products->count())
            <form id="assign-sport" method="post" action="{{ route('admin.products.assign-sport', request()->only('q','category','stock','needs_photo','flash')) }}" style="display:flex;align-items:center;gap:12px;padding:16px;flex-wrap:wrap">
                @csrf
                <label><input type="checkbox" onchange="document.querySelectorAll('[form=assign-sport]').forEach(box => box.checked = this.checked)"> Pilih semua di halaman ini</label>
                <select class="form-control admin-input" style="width:auto" name="sport" aria-label="Kategori olahraga" required>
                    <option value="">Pilih olahraga</option>
                    @foreach(\App\Models\Product::SPORTS as $sport)
                        <option>{{ $sport }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary">Terapkan ke pilihan</button>
            </form>
        @endif
        <div class="admin-table-wrap">
            <table class="admin-table product-inventory">
                <thead><tr><th>Produk</th><th>Brand & kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($products as $product)
                        @php($imageUrl = $product->imageUrl())
                        <tr>
                            <td><div class="product-primary">
                                @if(request()->boolean('needs_sport'))
                                    <input type="checkbox" form="assign-sport" name="ids[]" value="{{ $product->id }}" aria-label="Pilih {{ $product->displayName() }}">
                                @endif
                                <img class="product-thumb" src="{{ $imageUrl }}" alt="{{ $product->displayName() }}"><div><p class="font-medium text-default">{{ $product->displayName() }}</p><p class="text-xs text-subtle"> SKU BM-{{ str_pad((string) $product->id, 5, '0', STR_PAD_LEFT) }}</p></div></div></td>
                            <td><span class="block text-default">{{ $product->brand }}</span><span class="text-xs text-subtle">{{ $product->category }} {{ $product->sport }}</span></td>
                            <td>Rp {{ number_format($product->sellingPrice(), 0, ',', '.') }}
                                @if($product->flash_price)<br><small>Flash Sale · {{ $product->flashActive()?'Aktif':($product->flash_start->isFuture()?'Terjadwal':'Selesai') }}</small>@endif</td>
                            <td><span class="block">{{ $product->stock }} pasang</span>@if ($product->sizeStocks->isNotEmpty())<span class="block text-xs text-subtle">{{ $product->sizeStocks->map(fn ($sizeStock) => $sizeStock->size.': '.$sizeStock->stock)->implode(' · ') }}</span>@endif</td>
                            <td><span class="badge {{ $product->is_active ? 'badge-subtle-success' : 'badge-subtle-warning' }}">{{ $product->is_active ? 'Aktif' : 'Disembunyikan' }}</span></td>
                            <td><div class="product-actions"><a class="btn btn-subtle-neutral" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                            @if($product->variant_group)<a class="btn btn-subtle-neutral" href="{{ route('admin.products.create',['variant'=>$product->id]) }}">+ Warna</a>@endif
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">@csrf @method('DELETE')<button class="btn btn-subtle-neutral text-danger" type="submit">Hapus</button></form></div></td>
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
