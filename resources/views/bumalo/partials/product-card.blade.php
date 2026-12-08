@php
    $isWishlisted = in_array($product->id, $wishlistedIds ?? [], true);
    $avgRating = $product->reviews_avg_rating ? round((float) $product->reviews_avg_rating, 1) : null;
    $reviewCount = (int) ($product->reviews_count ?? 0);
    $sizes = collect($product->sizes ?? []);
@endphp

<article class="bumalo-card" data-wishlist-card>
    <div class="bumalo-card-media">
        <a href="{{ route('products.show', $product) }}" class="d-block h-100">
            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy">
        </a>

        <div class="bumalo-card-badges">
            @if ($product->stock < 1)
                <span class="bumalo-badge out">Stok habis</span>
            @elseif ($product->stock <= 5)
                <span class="bumalo-badge low">Sisa {{ $product->stock }} pasang</span>
            @else
                <span class="bumalo-badge">{{ $product->category }}</span>
            @endif
        </div>

        @auth
            <button
                type="button"
                class="bumalo-wishlist-btn {{ $isWishlisted ? 'is-active' : '' }}"
                data-wishlist-toggle
                data-wishlist-url="{{ route('wishlist.toggle', $product) }}"
                @if (! empty($removeCardOnUnwishlist)) data-wishlist-remove-card="true" @endif
                aria-label="Simpan {{ $product->name }} ke favorit"
                title="Simpan ke favorit"
            >
                <i class="fa {{ $isWishlisted ? 'fa-heart' : 'fa-heart-o' }}" aria-hidden="true"></i>
            </button>
        @else
            <a href="{{ route('login') }}" class="bumalo-wishlist-btn" aria-label="Masuk untuk simpan ke favorit" title="Masuk untuk simpan ke favorit">
                <i class="fa fa-heart-o" aria-hidden="true"></i>
            </a>
        @endauth
    </div>

    <div class="bumalo-card-body">
        <div class="bumalo-card-top">
            <span class="bumalo-card-brand">{{ $product->brand }}</span>
            @if ($reviewCount > 0)
                <span class="bumalo-card-rating">
                    <i class="fa fa-star" aria-hidden="true"></i>
                    {{ number_format($avgRating, 1) }} ({{ $reviewCount }})
                </span>
            @endif
        </div>

        <h3 class="bumalo-card-title">
            <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
        </h3>

        @if ($sizes->isNotEmpty())
            <div class="bumalo-card-sizes" aria-label="Ukuran tersedia">
                @foreach ($sizes->take(4) as $sizeItem)
                    <span class="bumalo-size-chip">{{ $sizeItem }}</span>
                @endforeach
                @if ($sizes->count() > 4)
                    <span class="bumalo-size-chip">+{{ $sizes->count() - 4 }}</span>
                @endif
            </div>
        @endif

        <div class="bumalo-card-footer">
            <span class="bumalo-card-price">
                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                @if ($product->isDiscounted())
                    <span class="bumalo-card-original-price">Rp {{ number_format((float) $product->compare_at_price, 0, ',', '.') }}</span>
                    <span class="bumalo-card-discount">-{{ $product->discountPercentage() }}%</span>
                @endif
            </span>
            <a href="{{ route('products.show', $product) }}" class="bumalo-card-cta">
                Detail <i class="fa fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</article>
