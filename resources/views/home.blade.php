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

    <!-- POST-HERO DARK OBSIDIAN & CRIMSON STREETWEAR SHOWCASE -->
    <div class="mv-dark-home">

        <!-- 2. SHOP BY CATEGORY (Editorial Lookbook Cards) -->
        @php
            $featuredCategories = $hotCategories->take(6)->values();
            $featuredCatCount = $featuredCategories->count();
        @endphp
        <section class="mv-dsec mv-dcat-sec" aria-labelledby="mv-cat-heading">
            <div class="mv-dwrap">
                <div class="mv-dcat-head">
                    <div class="mv-dcat-head-left">
                        <span class="mv-d-eyebrow-pill">
                            <span class="mv-d-eyebrow-dot" aria-hidden="true"></span>
                            {{ $homeSections['cat_eyebrow'] ?? 'Curated Collections' }}
                        </span>
                        <h2 id="mv-cat-heading" class="mv-d-serif-title">{{ $homeSections['cat_title'] ?? 'Shop By Category' }}</h2>
                        <p class="mv-d-sub">
                            {{ $homeSections['cat_subtitle'] ?? 'Signature streetwear silhouettes engineered for heavyweight comfort, clean proportions, and bold everyday presence.' }}
                        </p>
                    </div>

                    <a href="{{ route('categories.index') }}" class="mv-d-outline-pill">
                        <span>{{ $homeSections['cat_btn_text'] ?? 'View All Categories' }}</span>
                        <span class="mv-d-arrow" aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="mv-dcat-grid" data-cat-count="{{ $featuredCatCount }}">
                    @foreach($featuredCategories as $catIdx => $category)
                        @php
                            $catImage = !empty($category->image)
                                ? (str_starts_with((string) $category->image, 'http') ? $category->image : asset('storage/' . ltrim((string) $category->image, '/')))
                                : asset('frontend/images/hodie-1.jpeg');
                            $catCount = (int) ($category->products_count ?? 0);
                            $catNum = str_pad((string) ($catIdx + 1), 2, '0', STR_PAD_LEFT);
                            $catDesc = $category->description ?: ('Discover our exclusive collection of ' . strtolower($category->name) . ' crafted for elegance and warmth.');
                        @endphp
                        <a href="{{ route('category.products', $category->id) }}" class="mv-dcat-card">
                            <img src="{{ $catImage }}" alt="{{ $category->name }}" class="mv-dcat-img" loading="lazy">
                            <div class="mv-dcat-scrim" aria-hidden="true"></div>
                            <div class="mv-dcat-glow" aria-hidden="true"></div>

                            <div class="mv-dcat-top">
                                <div class="mv-dcat-meta">
                                    <span class="mv-dcat-num">{{ $catNum }}</span>
                                    <span class="mv-dcat-count">{{ $catCount }} {{ \Illuminate\Support\Str::plural('Style', $catCount) }}</span>
                                </div>
                                @if($category->is_trending)
                                    <span class="mv-dcat-trending">
                                        <span class="mv-dcat-trending-dot" aria-hidden="true"></span>
                                        Trending
                                    </span>
                                @endif
                            </div>

                            <div class="mv-dcat-bottom">
                                <span class="mv-dcat-bar" aria-hidden="true"></span>
                                <h3 class="mv-dcat-name">{{ $category->name }}</h3>
                                <p class="mv-dcat-desc">{{ $catDesc }}</p>
                                <div class="mv-dcat-footer">
                                    <span class="mv-dcat-cta">Explore Collection</span>
                                    <span class="mv-dcat-circle" aria-hidden="true">&rarr;</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- 3. TRENDING MENSWEAR -->
        <section class="mv-dsec mv-dprod-sec" id="shop" aria-labelledby="mv-prod-heading">
            <div class="mv-dwrap">
                <div class="mv-dprod-head">
                    <h2 id="mv-prod-heading" class="mv-d-serif-title mv-d-serif-center">{{ $homeSections['trending_title'] ?? 'Trending Menswear' }}</h2>

                    <div class="mv-d-tabs" role="tablist" aria-label="Filter products by category">
                        <button type="button" role="tab" aria-selected="true" data-home-tab="all" class="mv-d-tab is-active">
                            {{ $homeSections['trending_all_label'] ?? 'All Styles' }}
                        </button>
                        @foreach($hotCategories->take(6) as $category)
                            <button type="button" role="tab" aria-selected="false" data-home-tab="{{ \Illuminate\Support\Str::slug($category->name) }}" class="mv-d-tab">
                                {{ $category->name }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="mv-dprod-grid" id="mv-home-product-grid">
                    @forelse($bestSellingProducts->take(8) as $product)
                        @include('frontend.partials.product_card', ['product' => $product, 'cardStyle' => 'home'])
                    @empty
                        <div class="mv-dprod-empty">
                            No products available yet.
                        </div>
                    @endforelse
                </div>

                <div id="mv-home-filter-empty" class="mv-dprod-empty" style="display:none;">
                    No products found in this category yet.
                </div>

                <div class="mv-dprod-more">
                    <a href="{{ route('shop') }}" class="mv-d-outline-pill">
                        <span>{{ $homeSections['trending_btn_text'] ?? 'View All Products' }}</span>
                        <span class="mv-d-arrow" aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- 4. DYNAMIC NEW ARRIVAL & EXCLUSIVE DROP SHOWCASE + BOUND UPCOMING RELEASES -->
        @php
            $upcomingSource = (isset($boundUpcomingProducts) && $boundUpcomingProducts->isNotEmpty())
                ? $boundUpcomingProducts
                : ($newArrivalProducts->isNotEmpty() ? $newArrivalProducts : $bestSellingProducts);
            $upcomingItems = $upcomingSource->take(5)->values();
            if ($upcomingItems->count() > 0 && $upcomingItems->count() < 5) {
                $padded = collect();
                while ($padded->count() < 5) {
                    foreach ($upcomingItems as $u) {
                        $padded->push($u);
                        if ($padded->count() >= 5) {
                            break;
                        }
                    }
                }
                $upcomingItems = $padded;
            }
            $dropMainImage = !empty($dropConfig['featured_image'])
                ? asset('storage/' . ltrim((string) $dropConfig['featured_image'], '/'))
                : asset('frontend/images/hodie-1.jpeg');
        @endphp
        <section class="mv-dsec mv-ddrop-sec" aria-labelledby="mv-drop-heading">
            <div class="mv-ddrop-glow" aria-hidden="true"></div>
            <div class="mv-dwrap mv-ddrop-grid">
                <div class="mv-ddrop-left">
                    <span class="mv-d-red-kicker">{{ $dropConfig['kicker'] ?? 'New Arrival & Exclusive' }}</span>
                    <h2 id="mv-drop-heading" class="mv-d-display-title">
                        {{ $dropConfig['title_line_1'] ?? 'DROP #02 //' }}<br>{{ $dropConfig['title_line_2'] ?? 'URBAN ARMOR' }}
                    </h2>
                    <p class="mv-d-sub">
                        {{ $dropConfig['description'] ?? 'Reinforced outerwear & puff-print fleece engineered for cold city nights, bold proportions, and uncompromising comfort.' }}
                    </p>
                    <a href="{{ $dropConfig['btn_url'] ?? route('shop') }}" class="mv-d-red-pill">
                        <span>{{ $dropConfig['btn_text'] ?? 'Shop The Drop' }}</span>
                        <span class="mv-d-arrow" aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="mv-ddrop-center">
                    <div class="mv-ddrop-stage">
                        <div class="mv-ddrop-aura" aria-hidden="true"></div>
                        <img src="{{ $dropMainImage }}" alt="{{ $dropConfig['title_line_2'] ?? 'Featured Drop' }}" class="mv-ddrop-model" loading="lazy">
                    </div>
                </div>

                <div class="mv-ddrop-right">
                    <div class="mv-ddrop-upcoming-head">
                        <span>{{ $dropConfig['upcoming_heading'] ?? 'Upcoming Releases' }}</span>
                    </div>

                    <div class="mv-ddrop-marquee">
                        <div class="mv-ddrop-marquee-track">
                            @for($dup = 0; $dup < 2; $dup++)
                                <div class="mv-ddrop-marquee-group" @if($dup === 1) aria-hidden="true" @endif>
                                    @foreach($upcomingItems as $uIdx => $upItem)
                                        <a href="{{ route('product.details', $upItem->slug) }}" class="mv-ddrop-mini-card {{ $uIdx === 0 ? 'is-featured' : '' }}" title="{{ $upItem->name }}">
                                            <div class="mv-ddrop-mini-img-wrap">
                                                <img src="{{ $upItem->primary_image_url }}" alt="{{ $upItem->name }}" loading="lazy">
                                                <div class="mv-ddrop-mini-overlay">
                                                    <span class="mv-ddrop-mini-name">{{ \Illuminate\Support\Str::limit($upItem->name, 26) }}</span>
                                                </div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. DYNAMIC BRAND PHILOSOPHY / STORY -->
        @php
            $storyImage1 = !empty($homeSections['story_image_1'])
                ? asset('storage/' . ltrim((string) $homeSections['story_image_1'], '/'))
                : asset('frontend/images/promo-model.jpg');
            $storyImage2 = !empty($homeSections['story_image_2'])
                ? asset('storage/' . ltrim((string) $homeSections['story_image_2'], '/'))
                : asset('frontend/images/hodie-1.jpeg');
        @endphp
        <section class="mv-dsec mv-dstory-sec" aria-labelledby="mv-story-heading">
            <div class="mv-dwrap mv-dstory-grid">
                <div class="mv-dstory-left">
                    <span class="mv-d-red-kicker">{{ $homeSections['story_kicker'] ?? 'Our Philosophy' }}</span>
                    <h2 id="mv-story-heading" class="mv-d-display-title">
                        {{ $homeSections['story_title_1'] ?? 'BORN ON THE STREETS.' }}<br>{{ $homeSections['story_title_2'] ?? 'CRAFTED FOR THE BOLD.' }}
                    </h2>
                    <p class="mv-d-sub">
                        {{ $homeSections['story_description'] ?? "We don't follow trends — we build heavyweight essentials engineered for everyday confidence. Precision tailoring, breathable 400 GSM fleece, and fearless silhouettes built to stand out." }}
                    </p>
                    <a href="{{ $homeSections['story_btn_url'] ?? route('shop') }}" class="mv-d-outline-pill">
                        <span>{{ $homeSections['story_btn_text'] ?? 'Read Our Story' }}</span>
                        <span class="mv-d-arrow" aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="mv-dstory-right">
                    <div class="mv-dstory-collage">
                        <div class="mv-dstory-frame mv-dstory-frame-main">
                            <span class="mv-dstory-corner mv-dstory-tl" aria-hidden="true"></span>
                            <span class="mv-dstory-corner mv-dstory-br" aria-hidden="true"></span>
                            <img src="{{ $storyImage1 }}" alt="Marvique Streetwear Lookbook" loading="lazy">
                        </div>

                        <div class="mv-dstory-frame mv-dstory-frame-sub">
                            <span class="mv-dstory-corner mv-dstory-bl" aria-hidden="true"></span>
                            <img src="{{ $storyImage2 }}" alt="Heavyweight Fleece Craftsmanship" loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. STREET CREED (Customer Reviews 3x2 Grid) -->
        <section class="mv-dsec mv-drev-sec" aria-labelledby="mv-rev-heading">
            <div class="mv-dwrap">
                <div class="mv-drev-head">
                    <div>
                        <h2 id="mv-rev-heading" class="mv-d-serif-title">{{ $homeSections['reviews_title'] ?? 'Street Creed' }}</h2>
                        <p class="mv-d-sub">{{ $homeSections['reviews_subtitle'] ?? 'Customer Reviews' }}</p>
                    </div>

                    <div class="mv-drev-nav" aria-label="Customer reviews controls">
                        <button type="button" id="mv-rev-prev" class="mv-drev-nav-btn" aria-label="Previous reviews">&lsaquo;</button>
                        <button type="button" id="mv-rev-next" class="mv-drev-nav-btn" aria-label="Next reviews">&rsaquo;</button>
                    </div>
                </div>

                <div class="mv-drev-grid" id="mv-rev-track">
                    @foreach($homeReviews as $rIdx => $rev)
                        @php
                            $parts = preg_split('/\s+/', trim($rev['name'])) ?: ['M'];
                            $initials = strtoupper(mb_substr($parts[0], 0, 1) . (isset($parts[1]) ? mb_substr($parts[1], 0, 1) : ''));
                            $revAvatarImg = !empty($rev['image'])
                                ? asset('storage/' . ltrim((string) $rev['image'], '/'))
                                : ($rIdx % 2 === 0 ? asset('frontend/images/promo-model.jpg') : asset('frontend/images/hodie-1.jpeg'));
                        @endphp
                        <article class="mv-drev-card">
                            <div class="mv-drev-thumb">
                                <img src="{{ $revAvatarImg }}" alt="{{ $rev['name'] }}" loading="lazy">
                            </div>

                            <div class="mv-drev-content">
                                <div class="mv-drev-stars" aria-label="{{ $rev['rating'] }} out of 5 stars">
                                    @for($s = 1; $s <= 5; $s++)
                                        <svg class="mv-drev-star {{ $s <= $rev['rating'] ? 'is-filled' : '' }}" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                    @endfor
                                </div>

                                <div class="mv-drev-author">
                                    <span class="mv-drev-name">{{ $rev['name'] }}</span>
                                    <span class="mv-drev-role">{{ $rev['role'] ?? 'Verified Buyer' }}</span>
                                </div>

                                <p class="mv-drev-quote">"{{ $rev['comment'] }}"</p>
                            </div>
                        </article>
                    @endforeach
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
