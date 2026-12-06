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

    <!-- 2. CATEGORY SECTION (Editorial Obsidian & Crimson Showcase) -->
    @php
        $featuredCategories = $hotCategories->take(6)->values();
        $featuredCatCount = $featuredCategories->count();
    @endphp
    <section class="mv-cat-section" aria-labelledby="mv-cat-heading">
        <div class="mv-cat-container">
            <div class="mv-cat-header">
                <div class="mv-cat-header-left">
                    <span class="mv-cat-eyebrow">
                        <span class="mv-cat-eyebrow-dot"></span>
                        Curated Collections
                    </span>
                    <h2 id="mv-cat-heading" class="mv-cat-heading">Shop By Category</h2>
                    <div class="mv-cat-heading-bar" aria-hidden="true"></div>
                    <p class="mv-cat-subtitle">
                        Signature streetwear silhouettes engineered for heavyweight comfort, clean proportions, and bold everyday presence.
                    </p>
                </div>

                <div class="mv-cat-header-right">
                    <a href="{{ route('categories.index') }}" class="mv-cat-all-btn">
                        <span>View All Categories</span>
                        <span class="mv-cat-all-arrow" aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </div>

            <div class="mv-cat-grid" data-cat-count="{{ $featuredCatCount }}">
                @foreach($featuredCategories as $catIdx => $category)
                    @php
                        $catImage = !empty($category->image)
                            ? (str_starts_with((string) $category->image, 'http') ? $category->image : asset('storage/' . ltrim((string) $category->image, '/')))
                            : asset('frontend/images/hodie-1.jpeg');
                        $catCount = (int) ($category->products_count ?? 0);
                        $catNumber = str_pad((string) ($catIdx + 1), 2, '0', STR_PAD_LEFT);
                        $catDesc = $category->description ?: ('Explore our signature ' . strtolower($category->name) . ' crafted for uncompromising comfort and bold style.');
                    @endphp
                    <a href="{{ route('category.products', $category->id) }}" class="mv-cat-card">
                        <img src="{{ $catImage }}" alt="{{ $category->name }}" class="mv-cat-card-img" loading="lazy">
                        <div class="mv-cat-card-scrim" aria-hidden="true"></div>
                        <div class="mv-cat-card-glow" aria-hidden="true"></div>
                        <div class="mv-cat-card-border" aria-hidden="true"></div>

                        <div class="mv-cat-card-top">
                            <div class="mv-cat-card-meta">
                                <span class="mv-cat-index">{{ $catNumber }}</span>
                                <span class="mv-cat-count-pill">
                                    {{ $catCount }} {{ \Illuminate\Support\Str::plural('Style', $catCount) }}
                                </span>
                            </div>

                            @if($category->is_trending)
                                <span class="mv-cat-trending-pill">
                                    <span class="mv-cat-trending-dot"></span>
                                    Trending
                                </span>
                            @endif
                        </div>

                        <div class="mv-cat-card-bottom">
                            <span class="mv-cat-card-line" aria-hidden="true"></span>
                            <h3 class="mv-cat-card-title">{{ $category->name }}</h3>
                            <p class="mv-cat-card-desc">{{ $catDesc }}</p>

                            <div class="mv-cat-card-footer">
                                <span class="mv-cat-card-cta-label">Explore Collection</span>
                                <span class="mv-cat-card-arrow" aria-hidden="true">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 12h14m-6-6l6 6-6 6"></path>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 3. MAIN PRODUCT GRID -->
    <div class="container mx-auto px-4 md:px-8 py-16" id="shop">
        <div class="flex flex-col items-center mb-12 text-center">
            <h2 class="text-3xl md:text-4xl font-serif text-slate-900 mb-6">Trending Menswear</h2>

            <!-- Filter Tabs -->
            <div class="w-full overflow-x-auto scrollbar-hide">
                <div class="flex sm:flex-wrap justify-start sm:justify-center gap-6 md:gap-10 min-w-max pb-2 px-2 border-b border-slate-200">
                    <button type="button" data-home-tab="all" class="text-xs font-bold uppercase tracking-[0.15em] pb-3 border-b-2 transition-all border-amber-500 text-slate-900">
                        All Styles
                    </button>
                    @foreach($hotCategories as $category)
                        <button type="button" data-home-tab="{{ \Illuminate\Support\Str::slug($category->name) }}" class="text-xs font-bold uppercase tracking-[0.15em] pb-3 border-b-2 transition-all border-transparent text-slate-400 hover:text-slate-900">
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-3 gap-y-10 md:gap-x-6 md:gap-y-16">
            @forelse($bestSellingProducts as $product)
                @include('frontend.partials.product_card', ['product' => $product, 'cardStyle' => 'home'])
            @empty
                <div class="col-span-full py-12 text-center text-slate-500 text-sm">
                    No products available yet.
                </div>
            @endforelse
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('shop') }}" class="inline-block border-b-2 border-slate-900 text-slate-900 pb-1 font-bold uppercase tracking-[0.15em] text-xs hover:text-amber-600 hover:border-amber-600 transition">
                View All Products
            </a>
        </div>
    </div>

    <!-- 4. CRAFTSMANSHIP / TAILORING HIGHLIGHT SECTION -->
    <div class="bg-[#FDFBF7] border-y border-slate-200 py-16 md:py-24">
        <div class="container mx-auto px-4 md:px-8 max-w-6xl">
            <div class="flex flex-col md:flex-row items-center gap-10 md:gap-20">
                <div class="w-full md:w-1/2 flex justify-center relative">
                    <div class="absolute inset-0 bg-amber-100/40 rounded-full blur-3xl transform scale-75 -z-10"></div>
                    <img src="{{ asset('frontend/images/hodie-1.jpeg') }}" class="w-3/4 object-cover aspect-[4/5] rounded-t-full shadow-xl" alt="Tailoring Craftsmanship">
                </div>
                <div class="w-full md:w-1/2 text-left">
                    <span class="text-[10px] font-bold uppercase tracking-[0.3em] text-amber-700 mb-4 block">Tailoring Standard</span>
                    <h2 class="text-3xl md:text-5xl font-serif mb-8 leading-tight text-slate-900">Precision tailoring for the modern gentleman.</h2>

                    <div class="space-y-8">
                        <div class="flex items-start">
                            <div class="w-12 h-12 rounded-full bg-amber-50 text-amber-700 flex items-center justify-center shrink-0 mr-5 border border-amber-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold uppercase tracking-widest mb-2 text-slate-800">Breathable Fabrics</h4>
                                <p class="text-slate-500 text-sm leading-relaxed">Sourced from the finest mills to ensure all-day comfort without losing crisp structural form.</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="w-12 h-12 rounded-full bg-amber-50 text-amber-700 flex items-center justify-center shrink-0 mr-5 border border-amber-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold uppercase tracking-widest mb-2 text-slate-800">Impeccable Fit</h4>
                                <p class="text-slate-500 text-sm leading-relaxed">Engineered with modern athletic and regular cuts designed specifically to complement the male silhouette.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. CUSTOMER REVIEWS -->
    <div class="py-16 md:py-24 bg-white">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="text-center mb-14">
                <h2 class="text-3xl md:text-4xl font-serif text-slate-900 mb-3">Customer Notes</h2>
                <p class="text-sm text-slate-500 tracking-wide">Hear from gentlemen who dress with confidence.</p>
            </div>

            @php
                $displayReviews = [
                    ['name' => 'Tanvir Ahmed', 'rating' => 5, 'comment' => 'The fabric quality of the hoodies and sweatshirts is truly elite. Heavyweight 400 GSM fleece holds up remarkably well all winter.'],
                    ['name' => 'Fahim Chowdhury', 'rating' => 5, 'comment' => 'Ordering was seamless and delivery was surprisingly fast. The fit is true to size and the packaging feels exceptionally premium.'],
                    ['name' => 'Saiful Islam', 'rating' => 5, 'comment' => 'Clean cuts and sophisticated styling. Quickly became my go-to destination for contemporary streetwear and winter essentials.'],
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($displayReviews as $rev)
                    <div class="bg-[#FAF9F6] p-10 rounded-sm border border-slate-100 relative">
                        <svg class="w-8 h-8 text-amber-200 absolute top-6 left-6" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                        <div class="flex text-amber-500 mb-6 mt-6">
                            @for($s = 0; $s < $rev['rating']; $s++)
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            @endfor
                        </div>
                        <p class="text-slate-700 italic mb-8 text-sm leading-relaxed">"{{ $rev['comment'] }}"</p>
                        <div class="flex items-center">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest text-slate-900">{{ $rev['name'] }}</p>
                                <p class="text-[10px] text-amber-700 uppercase tracking-widest mt-0.5">Verified Buyer</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 6. NEWSLETTER -->
    <div class="bg-slate-900 py-20 text-white">
        <div class="container mx-auto px-4 text-center max-w-2xl">
            <h2 class="text-3xl font-serif text-amber-100 mb-4">Join The Gentleman's Club</h2>
            <p class="text-slate-400 mb-10 text-sm font-light">Subscribe to receive exclusive collection drops, style guides, and private member offers directly in your inbox.</p>
            <form id="newsletter-form" class="flex flex-col sm:flex-row gap-0 border border-slate-700 focus-within:border-amber-400 transition-colors rounded-sm overflow-hidden p-1">
                <input type="email" required placeholder="Enter your email address" class="flex-1 bg-transparent border-none px-6 py-4 text-sm focus:outline-none text-white placeholder-slate-500">
                <button type="submit" class="bg-amber-100 text-slate-950 px-8 py-4 font-bold uppercase tracking-widest text-[10px] hover:bg-white transition">Subscribe</button>
            </form>
        </div>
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
