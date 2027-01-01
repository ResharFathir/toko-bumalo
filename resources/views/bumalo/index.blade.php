@extends('bumalo.layouts.app')
@section('title','Bumalo.id | Sepatu olahraga dan kasual')
@section('content')
@php
    $brandMarks = ['Nike' => 'nike', 'Adidas' => 'adidas', 'New Balance' => 'newbalance', 'Puma' => 'puma', 'Asics' => 'asics'];
    $brandOrder = array_flip(array_keys($brandMarks));
@endphp
<main class="showroom">
    @if(session('status'))<div class="shop-alert shop-success">{{ session('status') }}</div>@endif
    @if($campaigns->isNotEmpty())
    <section class="campaign" data-home-slider aria-roledescription="carousel" aria-label="Koleksi Bumalo">
        <div aria-live="polite">
            @foreach($campaigns as $campaign)
                <div class="campaign-slide {{ $loop->first ? 'is-active' : '' }}" data-home-slide aria-hidden="{{ $loop->first ? 'false' : 'true' }}">
                    <img src="{{ asset($campaign->image) }}" alt="" fetchpriority="{{ $loop->first ? 'high' : 'low' }}">
                    <div class="pitch">
                        <span class="collection-label">{{ $campaign->label }}</span>
                        @if($loop->first)
                            <h1>{{ $campaign->headline }}<br>{{ $campaign->second_line }}<span>.</span></h1>
                        @else
                            <h2>{{ $campaign->headline }}<br>{{ $campaign->second_line }}<span>.</span></h2>
                        @endif
                        <a class="explore" href="{{ url($campaign->target) }}">{{ $campaign->button }}
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path d="M2 12h19m-8-8 8 8-8 8"/>
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
        @if($campaigns->count()>1)
        <div class="campaign-dots">
            @foreach($campaigns as $campaign)
                <button type="button" data-slider-to="{{ $loop->index }}" aria-label="{{ $campaign->label }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"></button>
            @endforeach
        </div>
        <div class="switcher">
            <button type="button" data-slider-prev aria-label="Koleksi sebelumnya"><i class="fa fa-angle-left"></i></button>
            <button type="button" data-slider-next aria-label="Koleksi selanjutnya"><i class="fa fa-angle-right"></i></button>
        </div>
        @endif
    </section>
    @endif

    <nav class="brandline" id="brand" aria-label="Belanja berdasarkan merek">
        @foreach ($brands->sortBy(fn ($brand) => $brandOrder[$brand] ?? count($brandOrder)) as $brand)
            <a href="{{ str_contains($brand,'/') ? route('products',['brand'=>$brand]) : route('brand.show',$brand) }}">
                @isset($brandMarks[$brand])
                    <img class="mark-{{ $brandMarks[$brand] }}" src="{{ asset('assets/images/'.$brandMarks[$brand].'.svg') }}" alt="{{ $brand }}">
                @else
                    <span @class(['mark-mills' => $brand === 'Mills'])>{{ $brand }}</span>
                @endisset
            </a>
        @endforeach
    </nav>

    <div class="container">
        <nav class="sport-links" aria-label="Jenis olahraga">
            @foreach(array_intersect(\App\Models\Product::SPORTS, $sports) as $sport)
                <a href="{{ route('products',['sport'=>$sport]) }}">{{ $sport }}</a>
            @endforeach
            @if($best->isNotEmpty())
                <a href="{{ route('products',['sort'=>'bestseller']) }}">Terlaris &nearr;</a>
            @endif
        </nav>
        @foreach([['Flash Sale',$deals,['flash'=>1]],['Terlaris',$best,['sort'=>'bestseller']]] as [$heading,$items,$filters])
            @if($items->isNotEmpty())
                <div class="collection-head"><h2>{{ $heading }}</h2><a href="{{ route('products',$filters) }}">Lihat Semua ↗</a></div>
                <div class="tiles">
                    @foreach($items as $product)
                        @include('bumalo.partials.product-card')
                    @endforeach
                </div>
            @endif
        @endforeach
        <div class="collection-head">
            <h2>Koleksi Terbaru</h2>
            <a href="{{ route('products', ['sort' => 'latest']) }}">Lihat Semua <span aria-hidden="true">↗</span></a>
        </div>
        <div class="tiles">
            @forelse($featuredProducts as $product)
                @include('bumalo.partials.product-card')
            @empty
                <p>Koleksi belum tersedia.</p>
            @endforelse
        </div>
        @if($homeSlides->isNotEmpty())
            <section class="spotlight" data-home-slider data-autoplay aria-roledescription="carousel" aria-label="Produk pilihan Bumalo">
                @foreach($homeSlides as $slide)
                    <a class="spotlight-item {{ $loop->first ? 'is-active' : '' }}" href="{{ route('products.show', $slide->product) }}" data-home-slide aria-hidden="{{ $loop->first ? 'false' : 'true' }}">
                        <div>
                            <span class="collection-label">Pilihan Bumalo</span>
                            <h2>{{ $slide->product->name }}</h2>
                            <span class="spotlight-link">Lihat Produk →</span>
                        </div>
                        <img src="{{ $slide->product->imageUrl() }}" alt="" loading="lazy">
                    </a>
                @endforeach
                @if($homeSlides->count() > 1)
                    <div class="switcher">
                        <button type="button" data-slider-prev aria-label="Produk sebelumnya"><i class="fa fa-angle-left"></i></button>
                        <button type="button" data-slider-next aria-label="Produk selanjutnya"><i class="fa fa-angle-right"></i></button>
                    </div>
                @endif
            </section>
        @endif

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
                    <a class="sheet" href="{{ route('products.show',$p) }}"><img src="{{ $p->imageUrl() }}" alt="" width="80"> {{ $p->name }} </a>
                @endforeach
            </div>
        @endif
    </div>
</main>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('[data-home-slider]').forEach((slider) => {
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

                let startX;
                slider.addEventListener('touchstart', (event) => {
                    startX = event.touches[0].clientX;
                }, { passive: true });
                slider.addEventListener('touchend', (event) => {
                    const distance = startX - event.changedTouches[0].clientX;
                    if (Math.abs(distance) > 60) showSlide(activeIndex + Math.sign(distance));
                });

                if (slider.hasAttribute('data-autoplay') && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    window.setInterval(() => {
                        if (!slider.matches(':hover, :focus-within')) showSlide(activeIndex + 1);
                    }, 6500);
                }
            }
        });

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
