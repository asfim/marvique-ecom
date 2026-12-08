@extends('layouts.app')

@section('title', 'Contemporary Menswear')

@section('content')
<div class="bg-[#FAF9F6] min-h-screen font-sans">

    <!-- 1. DYNAMIC HERO SECTION (Scroll-Stepping N-Product Showcase) -->
    <section class="mv-hero" id="mv-hero-section" data-hero-count="{{ count($heroSlides) }}">
        <div class="mv-hero-bg-shapes"></div>
        <div class="mv-hero-grid-overlay" aria-hidden="true"></div>
        <div class="mv-hero-sparks" aria-hidden="true">
            <span></span><span></span><span></span><span></span><span></span><span></span>
        </div>
        <div class="mv-hero-corner-stripes" aria-hidden="true">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <div class="mv-hero-inner">
            <!-- Left Content Column (100% Dynamic from Admin -> Homepage Settings) -->
            <div class="mv-hero-left">
                @if(!empty($heroConfig['badge_text']))
                    <div class="mv-hero-pill">
                        <span class="mv-hero-pill-dot"></span>
                        <span>{{ $heroConfig['badge_text'] }}</span>
                    </div>
                @endif

                <h1 class="mv-hero-title">
                    <span class="mv-hero-title-top">{{ $heroConfig['title_line_1'] ?? 'Wear Your' }}</span>
                    <span class="mv-hero-title-accent">{{ $heroConfig['title_line_2'] ?? 'Attitude.' }}</span>
                </h1>

                @if(!empty($heroConfig['subtitle']))
                    <p class="mv-hero-desc">{{ $heroConfig['subtitle'] }}</p>
                @endif

                <div class="mv-hero-actions">
                    <a href="{{ $heroConfig['primary_btn_url'] ?? route('shop') }}" class="mv-hero-btn-primary">
                        <span class="mv-hero-btn-shimmer" aria-hidden="true"></span>
                        <span>{{ $heroConfig['primary_btn_text'] ?? 'Shop Collection' }}</span>
                        <span class="mv-hero-btn-arrow">&rarr;</span>
                    </a>
                    @if(!empty($heroConfig['secondary_btn_text']))
                        <a href="{{ $heroConfig['secondary_btn_url'] ?? '#shop' }}" class="mv-hero-btn-outline">
                            <span>{{ $heroConfig['secondary_btn_text'] }}</span>
                            <span class="mv-hero-btn-arrow">&rarr;</span>
                        </a>
                    @endif
                </div>

                <div class="mv-hero-trust">
                    <div class="mv-hero-trust-item">
                        <span class="mv-hero-trust-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </span>
                        <div>
                            <div class="mv-hero-trust-top">{{ $heroConfig['trust_1_title'] ?? '100%' }}</div>
                            <div class="mv-hero-trust-sub">{{ $heroConfig['trust_1_sub'] ?? 'Premium Quality' }}</div>
                        </div>
                    </div>

                    <div class="mv-hero-trust-item">
                        <span class="mv-hero-trust-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                            </svg>
                        </span>
                        <div>
                            <div class="mv-hero-trust-top">{{ $heroConfig['trust_2_title'] ?? 'Fast' }}</div>
                            <div class="mv-hero-trust-sub">{{ $heroConfig['trust_2_sub'] ?? 'Nationwide Delivery' }}</div>
                        </div>
                    </div>

                    <div class="mv-hero-trust-item">
                        <span class="mv-hero-trust-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                        </span>
                        <div>
                            <div class="mv-hero-trust-top">{{ $heroConfig['trust_3_title'] ?? 'Easy' }}</div>
                            <div class="mv-hero-trust-sub">{{ $heroConfig['trust_3_sub'] ?? 'Returns' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Dynamic Showcase Column -->
            <div class="mv-hero-right">
                <div class="mv-hero-stage" id="mv-hero-stage">
                    <div class="mv-hero-aura" aria-hidden="true"></div>
                    <img
                        src="{{ asset('frontend/images/hero-stage.jpg') }}"
                        alt="Crimson Neon Stage"
                        class="mv-hero-stage-bg"
                    >

                    <!-- Dynamic Layered Product Slides (Each scroll advances to next uploaded image; last scroll releases page) -->
                    <div class="mv-hero-hoodie-deck" id="mv-hero-deck">
                        @foreach($heroSlides as $slideIdx => $slideUrl)
                            <div
                                class="mv-hero-hoodie-layer {{ $slideIdx === 0 ? 'is-current' : ($slideIdx === 1 ? 'is-next' : 'is-hidden-right') }}"
                                data-hero-slide="{{ $slideIdx }}"
                            >
                                <img
                                    src="{{ $slideUrl }}"
                                    alt="Featured Showcase {{ $slideIdx + 1 }}"
                                    class="mv-hero-hoodie"
                                >
                            </div>
                        @endforeach
                    </div>

                    @if(!empty($heroConfig['featured_tag']))
                        <div class="mv-hero-float-featured">
                            <div class="mv-hero-float-featured-inner">
                                <span class="mv-hero-float-star">&#9733;</span>
                                <span>{!! nl2br(e(str_replace(' ', "\n", trim($heroConfig['featured_tag'])))) !!}</span>
                            </div>
                        </div>
                    @endif

                    @if(!empty($heroConfig['spec_tag']))
                        <div class="mv-hero-float-spec">
                            <div class="mv-hero-float-spec-inner">
                                <span class="mv-hero-spec-dot"></span>
                                <span>{{ $heroConfig['spec_tag'] }}</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- HOMEPAGE STOREFRONT CANVAS (Clean Light-Minimalist + Obsidian & Crimson Accents) -->
    <div class="mv-home-main">

        <!-- 2. SHOP BY CATEGORY -->
        @php
            $featuredCategories = $hotCategories->take(5)->values();
            $featuredCatCount = $featuredCategories->count();
        @endphp
        <section class="mv-sec mv-cat-sec" aria-labelledby="mv-cat-heading">
            <div class="mv-wrap">
                <div class="mv-sec-head">
                    <div class="mv-sec-head-left">
                        <span class="mv-pill-badge">
                            <span class="mv-pill-badge-dot" aria-hidden="true"></span>
                            Our Categories
                        </span>
                        <h2 id="mv-cat-heading" class="mv-sec-title">
                            Shop By <span class="mv-accent-red">Category</span>
                        </h2>
                        <p class="mv-sec-sub">Find your favorite products from our wide range of categories.</p>
                    </div>

                    <a href="{{ route('categories.index') }}" class="mv-black-pill-btn">
                        <span>View All Categories</span>
                        <span class="mv-btn-arrow" aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="mv-cat-grid-clean" data-cat-count="{{ $featuredCatCount }}">
                    @foreach($featuredCategories as $category)
                        @php
                            $catImage = !empty($category->image)
                                ? (str_starts_with((string) $category->image, 'http') ? $category->image : asset('storage/' . ltrim((string) $category->image, '/')))
                                : asset('frontend/images/hodie-1.jpeg');
                        @endphp
                        <a href="{{ route('category.products', $category->id) }}" class="mv-cat-tile">
                            <div class="mv-cat-tile-img-wrap">
                                <img src="{{ $catImage }}" alt="{{ $category->name }}" class="mv-cat-tile-img" loading="lazy">
                            </div>
                            <h3 class="mv-cat-tile-name">{{ $category->name }}</h3>
                            <span class="mv-cat-tile-link">
                                <span>Shop Now</span>
                                <span class="mv-cat-tile-arrow" aria-hidden="true">&rarr;</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- 3. TRENDING PRODUCTS -->
        <section class="mv-sec mv-prod-sec" id="shop" aria-labelledby="mv-prod-heading">
            <div class="mv-wrap">
                <div class="mv-sec-head mv-sec-head-tabs">
                    <div class="mv-sec-head-left">
                        <h2 id="mv-prod-heading" class="mv-sec-title">Trending Products</h2>
                        <p class="mv-sec-sub">Best selling products this week. Don't miss out!</p>
                    </div>

                    <div class="mv-tab-pills" role="tablist" aria-label="Filter products by category">
                        <button type="button" role="tab" aria-selected="true" data-home-tab="all" class="mv-tab-pill is-active">
                            All Products
                        </button>
                        @foreach($hotCategories->take(6) as $category)
                            <button type="button" role="tab" aria-selected="false" data-home-tab="{{ \Illuminate\Support\Str::slug($category->name) }}" class="mv-tab-pill">
                                {{ $category->name }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="mv-prod-grid" id="mv-home-product-grid">
                    @forelse($bestSellingProducts->take(8) as $product)
                        @include('frontend.partials.product_card', ['product' => $product, 'cardStyle' => 'home'])
                    @empty
                        <div class="mv-prod-empty">
                            No products available yet.
                        </div>
                    @endforelse
                </div>

                <div id="mv-home-filter-empty" class="mv-prod-empty" style="display:none;">
                    No products found in this category yet.
                </div>
            </div>
        </section>

        <!-- 4. TRUST & BENEFITS BAR -->
        <section class="mv-sec mv-trust-sec" aria-label="Store benefits">
            <div class="mv-wrap">
                <div class="mv-trust-bar">
                    <div class="mv-trust-col">
                        <span class="mv-trust-ico" aria-hidden="true">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="1" y="3" width="15" height="13" rx="1"></rect>
                                <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                                <circle cx="5.5" cy="18.5" r="2.5"></circle>
                                <circle cx="18.5" cy="18.5" r="2.5"></circle>
                            </svg>
                        </span>
                        <div class="mv-trust-text">
                            <h4>Free Shipping</h4>
                            <p>On Orders Over ৳2500</p>
                        </div>
                    </div>

                    <div class="mv-trust-col">
                        <span class="mv-trust-ico" aria-hidden="true">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                <polyline points="9 12 11 14 15 10"></polyline>
                            </svg>
                        </span>
                        <div class="mv-trust-text">
                            <h4>Secure Payment</h4>
                            <p>100% Secure Checkout</p>
                        </div>
                    </div>

                    <div class="mv-trust-col">
                        <span class="mv-trust-ico" aria-hidden="true">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="1 4 1 10 7 10"></polyline>
                                <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path>
                            </svg>
                        </span>
                        <div class="mv-trust-text">
                            <h4>Easy Returns</h4>
                            <p>7 Days Return Policy</p>
                        </div>
                    </div>

                    <div class="mv-trust-col">
                        <span class="mv-trust-ico" aria-hidden="true">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
                                <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
                            </svg>
                        </span>
                        <div class="mv-trust-text">
                            <h4>24/7 Support</h4>
                            <p>Always Here To Help</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. DARK CRIMSON PROMO BANNER -->
        @php
            $promoCode = $promoCoupon?->code ?? 'WELCOME30';
            if ($promoCoupon) {
                $promoOffer = $promoCoupon->type === 'percent'
                    ? ((int) round((float) $promoCoupon->value) . '% Off')
                    : ('৳' . number_format((float) $promoCoupon->value, 0) . ' Off');
            } else {
                $promoOffer = '30% Off';
            }
        @endphp
        <section class="mv-sec mv-promo-sec" aria-label="Special Offer">
            <div class="mv-wrap">
                <div class="mv-promo-banner">
                    <div class="mv-promo-smoke" aria-hidden="true"></div>
                    <img
                        src="{{ asset('frontend/images/promo-model.jpg') }}"
                        alt="Featured Streetwear Look"
                        class="mv-promo-model"
                        loading="lazy"
                    >
                    <div class="mv-promo-vignette" aria-hidden="true"></div>

                    <div class="mv-promo-content">
                        <div class="mv-promo-left">
                            <h2 class="mv-promo-title">
                                Get {{ $promoOffer }}<br>On Your First Order
                            </h2>
                            <div class="mv-promo-code-row">
                                <span class="mv-promo-code-label">Use Code:</span>
                                <button type="button" class="mv-promo-code-pill" data-copy-coupon="{{ $promoCode }}" title="Click to copy coupon code">
                                    {{ $promoCode }}
                                </button>
                            </div>
                        </div>

                        <div class="mv-promo-right">
                            <a href="{{ route('shop') }}" class="mv-promo-cta">
                                <span>Shop Now</span>
                                <span class="mv-btn-arrow" aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. WHAT OUR CUSTOMERS SAY -->
        <section class="mv-sec mv-rev-sec" aria-labelledby="mv-rev-heading">
            <div class="mv-wrap">
                <div class="mv-sec-head mv-rev-head">
                    <div class="mv-sec-head-left">
                        <h2 id="mv-rev-heading" class="mv-sec-title">What Our Customers Say</h2>
                        <p class="mv-sec-sub">Trusted by thousands of happy customers.</p>
                    </div>

                    <div class="mv-rev-nav" aria-label="Customer reviews navigation">
                        <button type="button" id="mv-rev-prev" class="mv-rev-nav-btn" aria-label="Previous reviews">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="15 18 9 12 15 6"></polyline>
                            </svg>
                        </button>
                        <button type="button" id="mv-rev-next" class="mv-rev-nav-btn" aria-label="Next reviews">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="mv-rev-viewport">
                    <div class="mv-rev-track" id="mv-rev-track">
                        @foreach($homeReviews as $rev)
                            @php
                                $parts = preg_split('/\s+/', trim($rev['name'])) ?: ['M'];
                                $initials = strtoupper(mb_substr($parts[0], 0, 1) . (isset($parts[1]) ? mb_substr($parts[1], 0, 1) : ''));
                            @endphp
                            <article class="mv-rev-card">
                                <div class="mv-rev-top">
                                    <span class="mv-rev-avatar" aria-hidden="true">{{ $initials }}</span>
                                    <div class="mv-rev-author">
                                        <h3 class="mv-rev-name">{{ $rev['name'] }}</h3>
                                        <span class="mv-rev-role">{{ $rev['role'] ?? 'Happy Customer' }}</span>
                                    </div>
                                </div>

                                <div class="mv-rev-stars" aria-label="{{ $rev['rating'] }} out of 5 stars">
                                    @for($s = 1; $s <= 5; $s++)
                                        <svg class="mv-rev-star {{ $s <= $rev['rating'] ? 'is-filled' : '' }}" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                    @endfor
                                </div>

                                <p class="mv-rev-quote">"{{ $rev['comment'] }}"</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. SUBSCRIBE TO OUR NEWSLETTER -->
        <section class="mv-sec mv-news-sec" aria-labelledby="mv-news-heading">
            <div class="mv-wrap">
                <div class="mv-news-bar">
                    <div class="mv-news-left">
                        <span class="mv-news-ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"></path>
                            </svg>
                        </span>
                        <div>
                            <h2 id="mv-news-heading" class="mv-news-title">Subscribe to Our Newsletter</h2>
                            <p class="mv-news-sub">Get the latest updates and exclusive offers.</p>
                        </div>
                    </div>

                    <form id="newsletter-form" class="mv-news-form">
                        <input
                            type="email"
                            required
                            placeholder="Enter your email address..."
                            aria-label="Email address"
                            class="mv-news-input"
                        >
                        <button type="submit" class="mv-news-btn">Subscribe</button>
                    </form>
                </div>
            </div>
        </section>

    </div>

</div>
@endsection

@push('tracking')
<script>
    window.MARVIQUE_PAGE_TRACKING = {
        page: 'home',
        pvEventId: @json('pv_home_' . uniqid() . '_' . time())
    };
</script>
@endpush
