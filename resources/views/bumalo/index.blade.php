@extends('bumalo.layouts.app')
@section('title','Bumalo.id | Sepatu olahraga dan kasual')
@section('content')
<main class="container showroom">
    @if(session('status'))<div class="shop-alert shop-success">{{ session('status') }}</div>@endif
    <section class="drop">
        <div class="pitch">
            <small><i></i> BUMALO RUN CLUB &nbsp; / &nbsp; PEKANBARU</small>
            <h1>Temukan<br>ritmemu<span>.</span></h1>
            <p>Sepatu lari, latihan, dan kasual untuk setiap langkahmu.</p>
            <a class="explore" href="{{ route('products') }}">Jelajahi koleksi <span>↗</span></a>
        </div>
        <div class="stage" data-home-slider role="region" aria-roledescription="carousel" aria-label="Produk pilihan Bumalo">
            @forelse($homeSlides as $slide)
                <a class="sneaker {{ $loop->first?'is-active':'' }}" href="{{ route('products.show',$slide->product) }}" data-home-slide aria-hidden="{{ $loop->first?'false':'true' }}">
                    <img src="{{ $slide->product->imageUrl() }}" alt="{{ $slide->product->name }}">
                    @if($slide->product->isReferencePhoto())<small class="ref-sticker">Foto referensi</small>@endif
                    <b>{{ $slide->product->name }} &nbsp; ↗</b>
                </a>
            @empty
                <a class="sneaker is-active" href="{{ route('products') }}" data-home-slide><img src="{{ asset('assets/shoes/peg.webp') }}" alt="Koleksi Bumalo"></a>
            @endforelse
            @if($homeSlides->count()>1)
                <div class="switcher">
                    <button data-slider-prev aria-label="Sebelumnya">←</button>
                    @foreach($homeSlides as $slide)
                        <button data-slider-to="{{ $loop->index }}" aria-label="Slide {{ $loop->iteration }}" class="{{ $loop->first?'is-active':'' }}"></button>
                    @endforeach
                    <button data-slider-next aria-label="Selanjutnya">→</button>
                </div>
            @endif
        </div>
    </section>
    <div class="browse">
        <form action="{{ route('products') }}"><i class="fa fa-search"></i><input name="q" type="search" maxlength="120" placeholder="Cari dari {{ $productCount }} produk" aria-label="Cari sepatu"></form>
        <div class="browse-links">
            @foreach($categoryCounts->sortDesc()->take(5) as $category=>$count)
                <a href="{{ route('products',['category'=>$category]) }}">{{ $category }}</a>
            @endforeach
            <a href="{{ route('products',['discounted'=>1]) }}">Diskon %</a>
        </div>
    </div>
    <div class="collection-head"><h2>Pilihan terbaru</h2><a href="{{ route('products') }}">Lihat semua ↗</a></div>
    <div class="tiles">
        @forelse($featuredProducts as $product)
            @include('bumalo.partials.product-card')
        @empty
            <p>Koleksi belum tersedia.</p>
        @endforelse
    </div>
    @if($activeVoucher)
        <aside class="coupon">
            <div><small>VOUCHER BELANJA</small><h2>{{ $activeVoucher->name }}</h2><a href="{{ route('promo') }}">Lihat syarat dan promo lain →</a></div>
            <button data-copy-code="{{ $activeVoucher->code }}">{{ $activeVoucher->code }} &nbsp; <i class="fa fa-copy"></i></button>
        </aside>
    @endif
    @if($recent->isNotEmpty())
        <div class="collection-head"><h2>Terakhir dilihat</h2></div>
        <div class="tiles">
            @foreach($recent as $p)
                <a class="sheet" href="{{ route('products.show',$p) }}"><img src="{{ $p->imageUrl() }}" alt="" width="80"> {{ $p->name }} @if($p->isReferencePhoto())<small>Foto referensi</small>@endif</a>
            @endforeach
        </div>
    @endif
    <div class="brandline">
        @foreach($brands->take(10) as $brand)
            <a href="{{ route('products',['brand'=>$brand]) }}">{{ $brand }}</a>
        @endforeach
    </div>
</main>
@endsection

@push('scripts')
    <script>
        (() => {
            const slider = document.querySelector('[data-home-slider]');
            if (!slider) return;

            const slides = Array.from(slider.querySelectorAll('[data-home-slide]'));
            const dots = Array.from(slider.querySelectorAll('[data-slider-to]'));
            let activeIndex = 0;

            const showSlide = (index) => {
                activeIndex = (index + slides.length) % slides.length;

                slides.forEach((slide, slideIndex) => {
                    const isActive = slideIndex === activeIndex;
                    slide.classList.toggle('is-active', isActive);
                    slide.setAttribute('aria-hidden', String(!isActive));
                });

                dots.forEach((dot, dotIndex) => {
                    const isActive = dotIndex === activeIndex;
                    dot.classList.toggle('is-active', isActive);
                    dot.setAttribute('aria-pressed', String(isActive));
                });

            };

            if (slides.length > 1) {
                slider.querySelector('[data-slider-prev]')?.addEventListener('click', () => {
                    showSlide(activeIndex - 1);
                });
                slider.querySelector('[data-slider-next]')?.addEventListener('click', () => {
                    showSlide(activeIndex + 1);
                });
                dots.forEach((dot) => {
                    dot.addEventListener('click', () => {
                        showSlide(Number(dot.dataset.sliderTo));
                    });
                });

                if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    window.setInterval(() => {
                        if (!slider.matches(':hover, :focus-within')) showSlide(activeIndex + 1);
                    }, 6500);
                }
            }
        })();

        document.querySelectorAll('[data-copy-code]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const code = btn.dataset.copyCode;
                try {
                    await navigator.clipboard.writeText(code);
                    window.showBumaloToast(`Kode voucher ${code} berhasil disalin!`);
                } catch {
                    window.showBumaloToast(`Gunakan kode ${code} di halaman keranjang.`);
                }
            });
        });
    </script>
@endpush
