@extends('layouts.app')

@section('title', 'The Collection')

@section('content')
@php
    $allSizes = [];
    $allColors = [];
    foreach ($products as $p) {
        $groups = $p->attribute_groups;
        foreach ($groups['Size'] ?? [] as $s) {
            if (!in_array($s, $allSizes, true)) {
                $allSizes[] = $s;
            }
        }
        foreach ($groups['Color'] ?? [] as $c) {
            if (!in_array($c, $allColors, true)) {
                $allColors[] = $c;
            }
        }
    }
    $totalCount = $products->count();
@endphp

<div class="shop-page font-sans">

    <!-- Luxury Obsidian Editorial Hero -->
    <section class="cat-hero">
        <div class="cat-hero-inner" style="padding-top: 44px; padding-bottom: 52px;">
            <nav class="cat-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span class="cat-breadcrumb-sep">/</span>
                <span style="color:#ffffff;">The Collection</span>
            </nav>

            <div>
                <span class="cat-eyebrow">Marvique Archive</span>
            </div>

            <h1 class="cat-hero-title">The Collection</h1>
            <div style="width:64px;height:3px;background:#ED1B24;border-radius:999px;margin:0 auto 14px;"></div>
            <p class="cat-hero-sub" style="margin-bottom: 22px;">
                Explore our curated selection of contemporary menswear crafted for everyday elegance and sharp street presence.
            </p>

            <div class="cat-hero-stats">
                <span class="cat-stat-item">
                    <span class="cat-stat-dot"></span>
                    <strong>{{ $totalCount }}</strong> {{ \Illuminate\Support\Str::plural('Piece', $totalCount) }} Available
                </span>
                <span class="cat-stat-item">
                    <span class="cat-stat-dot"></span>
                    <strong>{{ $categories->count() }}</strong> {{ \Illuminate\Support\Str::plural('Category', $categories->count()) }}
                </span>
                <span class="cat-stat-item">
                    <span class="cat-stat-dot"></span>
                    Cash On Delivery
                </span>
            </div>
        </div>
    </section>

    <div class="shop-layout">

        <!-- LEFT SIDEBAR: FILTERS (DESKTOP) -->
        <aside class="shop-sidebar">
            <div class="shop-filter-card">
                <div class="shop-filter-head">
                    <h3 class="shop-filter-title">Refine Search</h3>
                    <button type="button" data-clear-filters data-clear-toggle="true" class="hidden shop-clear-btn">Clear All</button>
                </div>

                <!-- Category Filter -->
                <div class="shop-filter-group">
                    <h4 class="shop-filter-label">Categories</h4>
                    <div class="max-h-56 overflow-y-auto custom-scroll">
                        <label class="shop-cat-radio-row">
                            <input type="radio" name="filter_category" value="" checked data-filter-category>
                            <span>All Styles</span>
                        </label>
                        @foreach($categories as $category)
                            <label class="shop-cat-radio-row">
                                <input type="radio" name="filter_category" value="{{ \Illuminate\Support\Str::slug($category->name) }}" data-filter-category>
                                <span>{{ $category->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                @if(!empty($allSizes))
                    <!-- Size Filter -->
                    <div class="shop-filter-group">
                        <h4 class="shop-filter-label">Size</h4>
                        <div class="shop-chip-grid max-h-48 overflow-y-auto custom-scroll">
                            @foreach($allSizes as $size)
                                <label class="cursor-pointer">
                                    <input type="radio" name="filter_size" value="{{ $size }}" data-filter-size class="sr-only peer">
                                    <div class="shop-chip-pill">{{ $size }}</div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(!empty($allColors))
                    <!-- Color Filter -->
                    <div class="shop-filter-group">
                        <h4 class="shop-filter-label">Color</h4>
                        <div class="shop-chip-grid max-h-48 overflow-y-auto custom-scroll">
                            @foreach($allColors as $color)
                                <label class="cursor-pointer">
                                    <input type="radio" name="filter_color" value="{{ $color }}" data-filter-color class="sr-only peer">
                                    <div class="shop-chip-pill">{{ $color }}</div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Price Range Filter -->
                <div class="shop-filter-group">
                    <h4 class="shop-filter-label">Price Range</h4>
                    <div class="shop-price-grid">
                        <div class="shop-price-box">
                            <span>৳</span>
                            <input type="number" data-filter-min placeholder="Min">
                        </div>
                        <span style="color:#a3a3a3;font-weight:700;">—</span>
                        <div class="shop-price-box">
                            <span>৳</span>
                            <input type="number" data-filter-max placeholder="Max">
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- RIGHT CONTENT: PRODUCT GRID -->
        <div class="shop-main">

            <!-- Floating Toolbar -->
            <div class="shop-toolbar">
                <div class="shop-count-wrap">
                    <span class="shop-count-dot"></span>
                    <span id="catalog-count-label">
                        Showing {{ $totalCount > 0 ? '1-' . $totalCount : '0-0' }} of {{ $totalCount }} pieces
                    </span>
                </div>

                <div class="shop-toolbar-right">
                    <button type="button" data-open-filter-drawer class="shop-filter-trigger">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                        <span>Filter</span>
                    </button>

                    <select id="catalog-sort" class="shop-sort-select" aria-label="Sort products">
                        <option value="latest">Sort: Newest</option>
                        <option value="price_low">Price: Low to High</option>
                        <option value="price_high">Price: High to Low</option>
                    </select>
                </div>
            </div>

            <!-- Active Filters Indicator -->
            <div id="active-filters-bar" class="hidden shop-active-bar">
                <span style="font-size:11px;font-weight:800;text-transform:uppercase;letter-spacing:0.12em;color:#ED1B24;">Active Filters:</span>
                <div id="active-filters-tags" class="flex flex-wrap gap-2"></div>
                <button type="button" data-clear-filters class="shop-clear-btn ml-auto">Clear All</button>
            </div>

            <!-- PRODUCT GRID -->
            <div id="catalog-product-grid" class="shop-grid">
                @foreach($products as $product)
                    @include('frontend.partials.product_card', ['product' => $product, 'cardStyle' => 'catalog', 'loopIndex' => $loop->iteration])
                @endforeach
            </div>

            <!-- Empty Filter State -->
            <div id="catalog-empty-state" class="{{ $totalCount > 0 ? 'hidden' : '' }} shop-empty-card">
                <div class="w-16 h-16 bg-stone-50 border border-stone-200 rounded-full flex items-center justify-center mx-auto mb-4 text-stone-400">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <h3 class="text-xl font-serif text-stone-900 mb-2">No styles found</h3>
                <p class="text-stone-500 text-sm mb-6">We couldn't find any products matching your current filters.</p>
                <button type="button" data-clear-filters class="cat-btn-red" style="cursor:pointer;">Clear All Filters</button>
            </div>

        </div>
    </div>

    <!-- MOBILE FILTER DRAWER -->
    <div id="mobile-filter-drawer" class="hidden fixed inset-0 z-50 lg:hidden">
        <div class="fixed inset-0 bg-stone-900/70 backdrop-blur-sm" data-close-filter-drawer></div>
        <div class="fixed inset-0 flex justify-end pointer-events-none">
            <div class="w-[85vw] max-w-sm h-[100dvh] bg-white flex flex-col shadow-2xl pointer-events-auto">
                <div class="px-5 py-4 flex justify-between items-center border-b border-stone-200 shrink-0">
                    <h2 class="text-sm font-bold uppercase tracking-[0.14em] text-stone-900">Filter Collection</h2>
                    <button type="button" data-close-filter-drawer class="sh-icon-btn" style="width:34px;height:34px;" aria-label="Close filters">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto px-5 py-6 custom-scroll">
                    <div class="shop-filter-group">
                        <h4 class="shop-filter-label">Categories</h4>
                        <div>
                            <label class="shop-cat-radio-row">
                                <input type="radio" name="mobile_filter_category" value="" checked data-filter-category>
                                <span>All Styles</span>
                            </label>
                            @foreach($categories as $category)
                                <label class="shop-cat-radio-row">
                                    <input type="radio" name="mobile_filter_category" value="{{ \Illuminate\Support\Str::slug($category->name) }}" data-filter-category>
                                    <span>{{ $category->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    @if(!empty($allSizes))
                        <div class="shop-filter-group">
                            <h4 class="shop-filter-label">Size</h4>
                            <div class="shop-chip-grid">
                                @foreach($allSizes as $size)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="mobile_filter_size" value="{{ $size }}" data-filter-size class="sr-only peer">
                                        <div class="shop-chip-pill">{{ $size }}</div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(!empty($allColors))
                        <div class="shop-filter-group">
                            <h4 class="shop-filter-label">Color</h4>
                            <div class="shop-chip-grid">
                                @foreach($allColors as $color)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="mobile_filter_color" value="{{ $color }}" data-filter-color class="sr-only peer">
                                        <div class="shop-chip-pill">{{ $color }}</div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="shop-filter-group">
                        <h4 class="shop-filter-label">Price Range</h4>
                        <div class="shop-price-grid">
                            <div class="shop-price-box">
                                <span>৳</span>
                                <input type="number" data-filter-min placeholder="Min">
                            </div>
                            <span style="color:#a3a3a3;font-weight:700;">—</span>
                            <div class="shop-price-box">
                                <span>৳</span>
                                <input type="number" data-filter-max placeholder="Max">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-stone-200 p-4 flex gap-3 bg-stone-50 shrink-0">
                    <button type="button" data-clear-filters data-close-filter-drawer class="sh-cart-btn-outline flex-1" style="cursor:pointer;">Clear</button>
                    <button type="button" data-close-filter-drawer class="sh-cart-btn-primary flex-1" style="cursor:pointer;">Apply Filters</button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('tracking')
@php
    $shopContentIds = [];
    $shopDlItems = [];
    foreach ($products as $idx => $pItem) {
        $pId = (string) ($pItem->sku ?: $pItem->id);
        $shopContentIds[] = $pId;
        $shopDlItems[] = [
            'item_id' => $pId,
            'item_name' => $pItem->name,
            'item_category' => $pItem->category?->name ?? 'Menswear',
            'price' => (float) $pItem->effective_price,
            'index' => $idx + 1,
        ];
    }
@endphp
<script>
    window.MARVIQUE_PAGE_TRACKING = {
        page: 'shop',
        pvEventId: @json('pv_shop_' . uniqid() . '_' . time()),
        listEventId: @json('vlist_shop_' . uniqid() . '_' . time()),
        listName: 'All Collection',
        contentIds: @json($shopContentIds),
        dlItems: @json($shopDlItems)
    };
</script>
@endpush
