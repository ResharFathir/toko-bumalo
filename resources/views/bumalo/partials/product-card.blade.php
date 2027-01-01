@php
    $isWishlisted = in_array($product->id, $wishlistedIds ?? [], true);
    $comparisonIds = session('comparison_product_ids', []);
    $isCompared = is_array($comparisonIds) && in_array($product->id, $comparisonIds, true);
    $comparisonIsFull = is_array($comparisonIds) && count($comparisonIds) >= 4;
    $avgRating = $product->reviews_avg_rating ? round((float) $product->reviews_avg_rating, 1) : null;
    $reviewCount = (int) ($product->reviews_count ?? 0);
    $sizes = collect($product->availableSizes());
@endphp

<article class="bumalo-card" data-wishlist-card>
    <div class="bumalo-card-media">
        <a href="{{ route('products.show', $product) }}" class="d-block h-100">
            <img src="{{ $product->imageUrl() }}" alt="{{ $product->displayName() }}" loading="lazy">
        </a>

        <button type="button" class="quick-open" data-preview="{{ route('products.preview',$product) }}" data-id="{{ $product->id }}" aria-label="Lihat cepat {{ $product->displayName() }}"><i class="fa fa-eye" aria-hidden="true"></i><span> Lihat cepat</span></button>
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
                aria-label="Simpan {{ $product->displayName() }} ke favorit"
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
        @if($product->flashActive())<span class="sale-time" data-deadline="{{ $product->flash_end->timestamp }}">Flash Sale</span>@endif
        @if(isset($product->sold))<small>{{ $product->sold }} pasang terjual</small>@endif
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
            <a href="{{ route('products.show', $product) }}">{{ $product->displayName() }}</a>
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
                Rp {{ number_format((float) $product->sellingPrice(), 0, ',', '.') }}
                @if ($product->isDiscounted())
                    <span class="bumalo-card-original-price">Rp {{ number_format((float) $product->originalPrice(), 0, ',', '.') }}</span>
                    <span class="bumalo-card-discount">-{{ $product->discountPercentage() }}%</span>
                @endif
            </span>
            <a href="{{ route('products.show', $product) }}" class="bumalo-card-cta">
                Detail <i class="fa fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>

        <form method="POST" action="{{ route('comparison.store', $product) }}">
            @csrf
            <button type="submit" class="bumalo-card-compare" @disabled($isCompared || $comparisonIsFull)>
                <svg class="nav-button-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="4" width="8" height="16" rx="1.5"></rect>
                    <rect x="13" y="4" width="8" height="16" rx="1.5"></rect>
                    <path d="M5.5 9h3M5.5 13h3M15.5 9h3M15.5 13h3"></path>
                </svg>
                {{ $isCompared ? 'Sudah di perbandingan' : ($comparisonIsFull ? 'Maks. 4 produk' : 'Bandingkan') }}
            </button>
        </form>
    </div>
</article>
