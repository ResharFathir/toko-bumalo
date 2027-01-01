@extends('admin.layouts.app')

@section('title', $product->exists ? 'Edit produk' : 'Tambah produk')
@section('heading', $product->exists ? 'Edit produk' : 'Tambah produk')

@section('content')
    @php
        $submittedSizeStocks = old('size_stocks');
        if (is_array($submittedSizeStocks)) {
            $sizeStockRows = array_values($submittedSizeStocks);
        } elseif ($product->sizeStocks->isNotEmpty()) {
            $sizeStockRows = $product->sizeStocks->map(fn ($sizeStock) => ['size' => $sizeStock->size, 'stock' => $sizeStock->stock])->all();
        } else {
            $legacySizes = $product->sizes ?? [];
            $sizeStockRows = collect($legacySizes)->map(fn ($size, $index) => ['size' => $size, 'stock' => $index === 0 ? ($product->stock ?? 0) : 0])->all();

            if ($sizeStockRows === [] && $product->exists) {
                $sizeStockRows[] = ['size' => '', 'stock' => $product->stock ?? 0];
            }

            if ($sizeStockRows === []) {
                $sizeStockRows[] = ['size' => '', 'stock' => 0];
            }
        }
        $hasLegacyStock = $product->exists && $product->sizeStocks->isEmpty() && ($product->stock ?? 0) > 0;
    @endphp
    <div class="form-page-head"><a href="{{ route('admin.products.index') }}" class="text-sm text-primary no-underline">← Kembali ke katalog</a><h2>{{ $product->exists ? 'Perbarui produk' : 'Produk baru' }}</h2><p>Lengkapi informasi produk dan stok.</p></div>
    @if ($errors->any())<div class="notice mb-6 text-sm text-danger">{{ $errors->first() }}</div>@endif

    <form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data" class="card form-card">
        @csrf
        @if ($product->exists) @method('PUT') @endif
        <div class="product-form-grid">
            <label class="product-field">Nama produk<input class="form-control admin-input" name="name" value="{{ old('name', $product->name) }}" maxlength="160" required></label>
            <label class="product-field">Brand<input class="form-control admin-input" name="brand" value="{{ old('brand', $product->brand) }}" maxlength="100" required></label>
            <label class="product-field">Kategori<input class="form-control admin-input" list="categories" name="category" maxlength="80" value="{{ old('category',$product->category) }}" required><datalist id="categories">@foreach(\App\Models\Product::distinct()->pluck('category')->merge(['Pria','Wanita','Anak-anak','Unisex'])->unique() as $category)<option value="{{ $category }}"></option>@endforeach</datalist></label>
            <label class="product-field">Jenis olahraga
                <select name="sport" class="form-control admin-input"><option value="">Belum diklasifikasikan</option>
                    @foreach(\App\Models\Product::SPORTS as $sport)
                        <option @selected(old('sport',$product->sport)===$sport)>{{ $sport }}</option>
                    @endforeach
                </select>
            </label>
            <label class="product-field">Kode model (varian)<input class="form-control admin-input" name="variant_group" maxlength="80" placeholder="Contoh PEGASUS-40" value="{{ old('variant_group',$product->variant_group) }}"></label>
            <label class="product-field">Warna<input class="form-control admin-input" name="color" maxlength="50" placeholder="Contoh Hitam / Putih" value="{{ old('color',$product->color) }}"></label>
            <p class="field-wide field-help">Buat produk terpisah untuk setiap warna dengan merek dan kode model yang sama. Foto, harga dan stok masing-masing warna dikelola sendiri.</p>
            <label class="product-field">Harga (Rupiah)<input class="form-control admin-input" type="number" name="price" value="{{ old('price', $product->price) }}" min="0" step="1000" required></label>
            <label class="product-field">Harga sebelum diskon (opsional)<input class="form-control admin-input" type="number" name="compare_at_price" value="{{ old('compare_at_price', $product->compare_at_price) }}" min="0" step="1000"><span class="field-help">Isi lebih tinggi dari harga jual untuk menampilkan label diskon.</span></label>
            <label class="product-field">Harga Flash Sale (Rp)<input type="number" class="form-control admin-input" name="flash_price" min="1" value="{{ old('flash_price',$product->flash_price) }}"></label>
            @foreach(['flash_start'=>'Mulai','flash_end'=>'Berakhir'] as $key=>$label)
                <label class="product-field">{{ $label }} (WIB)<input class="form-control admin-input" name="{{ $key }}" type="datetime-local" value="{{ old($key,$product->$key?->copy()->setTimezone('Asia/Jakarta')->format('Y-m-d\TH:i')) }}"></label>
            @endforeach
            <p class="field-help">Kosongkan harga dan kedua tanggal untuk menonaktifkan Flash Sale.</p>
            <div class="product-field field-wide">
                <div><span>Ukuran dan stok</span><span class="field-help">Atur jumlah stok untuk setiap ukuran. Total stok produk dihitung otomatis.</span></div>
                @if ($hasLegacyStock)
                    <div class="notice text-sm">Stok lama {{ $product->stock }} pasang belum memiliki rincian ukuran. Nilai awal ditempatkan pada ukuran pertama; sesuaikan pembagiannya sebelum menyimpan.</div>
                @endif
                <div class="size-stock-list" data-size-stock-list data-next-index="{{ count($sizeStockRows) }}">
                    @foreach ($sizeStockRows as $index => $sizeStock)
                        <div class="size-stock-row" data-size-stock-row>
                            <label class="product-field">Ukuran<input class="form-control admin-input" name="size_stocks[{{ $index }}][size]" value="{{ $sizeStock['size'] ?? '' }}" maxlength="20" placeholder="Contoh: 40" required></label>
                            <label class="product-field">Stok (pasang)<input class="form-control admin-input" type="number" name="size_stocks[{{ $index }}][stock]" value="{{ $sizeStock['stock'] ?? 0 }}" min="0" max="1000000" required></label>
                            <button class="btn btn-subtle-neutral size-stock-remove" type="button" data-remove-size-stock aria-label="Hapus ukuran">Hapus</button>
                        </div>
                    @endforeach
                </div>
                <button class="btn btn-subtle-neutral size-stock-add" type="button" data-add-size-stock>+ Tambah ukuran</button>
                <template id="size-stock-row-template">
                    <div class="size-stock-row" data-size-stock-row>
                        <label class="product-field">Ukuran<input class="form-control admin-input" name="size_stocks[__INDEX__][size]" maxlength="20" placeholder="Contoh: 40" required></label>
                        <label class="product-field">Stok (pasang)<input class="form-control admin-input" type="number" name="size_stocks[__INDEX__][stock]" value="0" min="0" max="1000000" required></label>
                        <button class="btn btn-subtle-neutral size-stock-remove" type="button" data-remove-size-stock aria-label="Hapus ukuran">Hapus</button>
                    </div>
                </template>
            </div>
            <label class="product-field field-wide">Deskripsi<textarea class="form-control admin-textarea" name="description" maxlength="5000">{{ old('description', $product->description) }}</textarea></label>
            @if($product->exists)
                <div class="field-wide">
                    <img class="product-thumb" style="width:120px;height:100px" src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
                </div>
            @endif
            <label class="product-field field-wide">Foto produk<span class="field-help">JPG, PNG, atau WebP · maksimal 4 MB</span><input class="form-control admin-input" type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
            <label class="product-field field-wide">Galeri foto (maksimal 6 foto tambahan, 4 MB per foto)
                <input type="file" multiple name="gallery[]" class="form-control admin-input" accept="image/jpeg,image/png,image/webp">
            </label>
            @foreach($product->gallery ?? [] as $index=>$photo)
                <label class="product-field"><img src="{{ asset('storage/'.$photo) }}" width="100" alt="Foto {{ $index+1 }}"><span><input type="checkbox" name="remove_photos[]" value="{{ $index }}"> Hapus saat disimpan</span></label>
            @endforeach
            @if ($product->exists)<label class="product-field field-wide product-visible"><span><input class="form-check-input" type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))> Tampilkan produk di katalog pelanggan</span></label>@endif
        </div>
        <div class="product-form-footer"><a href="{{ route('admin.products.index') }}" class="btn btn-subtle-neutral">Batal</a><button class="btn btn-primary" type="submit">{{ $product->exists ? 'Simpan perubahan' : 'Simpan produk' }}</button></div>
    </form>
    <script>
        (() => {
            const list = document.querySelector('[data-size-stock-list]');
            const template = document.getElementById('size-stock-row-template');

            if (!list || !template) {
                return;
            }

            document.querySelector('[data-add-size-stock]').addEventListener('click', () => {
                const index = Number(list.dataset.nextIndex);
                const row = template.content.cloneNode(true);

                row.querySelectorAll('[name]').forEach((input) => {
                    input.name = input.name.replace('__INDEX__', index);
                });
                list.append(row);
                list.dataset.nextIndex = String(index + 1);
            });

            list.addEventListener('click', (event) => {
                const removeButton = event.target.closest('[data-remove-size-stock]');

                if (removeButton && list.querySelectorAll('[data-size-stock-row]').length > 1) {
                    removeButton.closest('[data-size-stock-row]').remove();
                }
            });
        })();
    </script>
@endsection
