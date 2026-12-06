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

<div class="bg-[#FAF9F6] min-h-screen font-sans pb-20">

    <!-- Top Minimal Breadcrumb -->
    <div class="border-b border-stone-200 bg-white hidden md:block">
        <div class="container mx-auto px-4 md:px-8 py-3">
            <nav class="text-[10px] font-bold uppercase tracking-[0.2em] text-stone-400">
                <a href="{{ route('home') }}" class="hover:text-rose-600 transition">Home</a>
                <span class="mx-2">/</span>
                <span class="text-stone-900">The Collection</span>
            </nav>
        </div>
    </div>

    <!-- Header Section -->
    <div class="container mx-auto px-4 md:px-8 py-8 md:py-12 text-center">
        <h1 class="text-3xl md:text-5xl font-serif text-stone-900 mb-3 md:mb-4">The Collection</h1>
        <p class="text-xs md:text-sm text-stone-500 font-light max-w-lg mx-auto px-2">Explore our curated selection of contemporary menswear crafted for everyday elegance.</p>
    </div>

    <div class="container mx-auto px-4 md:px-8">
        <div class="flex flex-col lg:flex-row gap-6 lg:gap-10">

            <!-- LEFT SIDEBAR: FILTERS (DESKTOP) -->
            <div class="hidden lg:block w-64 flex-none">
                <div class="sticky top-24 pr-2">
                    <div class="flex justify-between items-center mb-6 border-b border-stone-200 pb-4">
                        <h3 class="text-sm font-bold uppercase tracking-[0.2em] text-stone-900">Refine</h3>
                        <button type="button" data-clear-filters data-clear-toggle="true" class="hidden text-[10px] uppercase tracking-widest text-rose-600 hover:text-stone-900 transition font-bold">Clear All</button>
                    </div>

                    <!-- Category Filter -->
                    <div class="mb-8 border-b border-stone-100 pb-6">
                        <h4 class="text-xs font-bold uppercase tracking-widest text-stone-900 mb-4">Styles</h4>
                        <div class="space-y-3 max-h-56 overflow-y-auto custom-scroll pr-2">
                            <label class="flex items-center cursor-pointer group">
                                <input type="radio" name="filter_category" value="" checked data-filter-category class="form-radio text-rose-400 border-stone-300 focus:ring-rose-200 focus:ring-offset-0 bg-stone-50">
                                <span class="ml-3 text-sm text-stone-600 group-hover:text-stone-900 transition truncate">All Styles</span>
                            </label>
                            @foreach($categories as $category)
                                <label class="flex items-center cursor-pointer group">
                                    <input type="radio" name="filter_category" value="{{ \Illuminate\Support\Str::slug($category->name) }}" data-filter-category class="form-radio text-rose-400 border-stone-300 focus:ring-rose-200 focus:ring-offset-0 bg-stone-50">
                                    <span class="ml-3 text-sm text-stone-600 group-hover:text-stone-900 transition truncate">{{ $category->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    @if(!empty($allSizes))
                        <!-- Size Filter -->
                        <div class="mb-8 border-b border-stone-100 pb-6">
                            <h4 class="text-xs font-bold uppercase tracking-widest text-stone-900 mb-4">Size</h4>
                            <div class="flex flex-wrap gap-2 max-h-48 overflow-y-auto custom-scroll pr-1">
                                @foreach($allSizes as $size)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="filter_size" value="{{ $size }}" data-filter-size class="sr-only peer">
                                        <div class="w-10 h-10 flex items-center justify-center border border-stone-200 text-xs font-medium text-stone-600 peer-checked:bg-stone-900 peer-checked:text-white peer-checked:border-stone-900 hover:border-stone-400 transition">{{ $size }}</div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(!empty($allColors))
                        <!-- Color Filter -->
                        <div class="mb-8 border-b border-stone-100 pb-6">
                            <h4 class="text-xs font-bold uppercase tracking-widest text-stone-900 mb-4">Color</h4>
                            <div class="flex flex-wrap gap-2 max-h-48 overflow-y-auto custom-scroll pr-1">
                                @foreach($allColors as $color)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="filter_color" value="{{ $color }}" data-filter-color class="sr-only peer">
                                        <div class="px-4 py-2 border border-stone-200 text-xs font-medium text-stone-600 peer-checked:bg-stone-900 peer-checked:text-white peer-checked:border-stone-900 hover:border-stone-400 transition truncate max-w-[140px]">{{ $color }}</div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Price Range Filter -->
                    <div class="mb-10">
                        <h4 class="text-xs font-bold uppercase tracking-widest text-stone-900 mb-4">Price Range</h4>
                        <div class="flex items-center gap-2">
                            <div class="relative flex-1">
                                <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-stone-400 text-sm">৳</span>
                                <input type="number" data-filter-min placeholder="Min" class="w-full bg-white border border-stone-200 pl-7 pr-2 py-2 text-sm focus:border-rose-300 focus:ring-0 text-stone-800 transition">
                            </div>
                            <span class="text-stone-400">-</span>
                            <div class="relative flex-1">
                                <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-stone-400 text-sm">৳</span>
                                <input type="number" data-filter-max placeholder="Max" class="w-full bg-white border border-stone-200 pl-7 pr-2 py-2 text-sm focus:border-rose-300 focus:ring-0 text-stone-800 transition">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT CONTENT: PRODUCT GRID -->
            <div class="flex-1 min-w-0">

                <!-- Toolbar -->
                <div class="flex flex-row justify-between items-center mb-6 md:mb-8 pb-4 border-b border-stone-200 gap-4">
                    <div id="catalog-count-label" class="text-[10px] md:text-xs text-stone-500 font-medium tracking-wide">
                        Showing {{ $totalCount > 0 ? '1-' . $totalCount : '0-0' }} of {{ $totalCount }} pieces
                    </div>

                    <div class="flex items-center gap-2 md:gap-4">
                        <button type="button" data-open-filter-drawer class="lg:hidden flex items-center justify-center text-[9px] font-bold uppercase tracking-widest text-stone-900 border border-stone-300 px-3 py-1.5 hover:bg-stone-50 transition bg-white shrink-0">
                            <svg class="w-3 h-3 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                            Filter
                        </button>

                        <div class="relative shrink-0">
                            <select id="catalog-sort" class="appearance-none bg-transparent border-none text-[9px] md:text-[10px] font-bold uppercase tracking-widest text-stone-900 cursor-pointer focus:ring-0 px-1 py-1.5 md:py-2 pr-5 md:pr-6">
                                <option value="latest">Newest</option>
                                <option value="price_low">Price (Low-High)</option>
                                <option value="price_high">Price (High-Low)</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center text-stone-900">
                                <svg class="fill-current h-3 w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active Filters Indicator -->
                <div id="active-filters-bar" class="hidden flex flex-wrap items-center gap-2 mb-6 pb-4 border-b border-stone-100">
                    <span class="text-[9px] md:text-[10px] text-stone-400 uppercase tracking-widest">Active:</span>
                    <div id="active-filters-tags" class="flex flex-wrap gap-2"></div>
                    <button type="button" data-clear-filters class="text-[9px] text-rose-600 underline uppercase tracking-widest font-bold ml-2">Clear</button>
                </div>

                <!-- PRODUCT GRID -->
                <div id="catalog-product-grid" class="grid grid-cols-2 md:grid-cols-3 gap-x-2 gap-y-6 md:gap-x-4 md:gap-y-10">
                    @foreach($products as $product)
                        @include('frontend.partials.product_card', ['product' => $product, 'cardStyle' => 'catalog', 'loopIndex' => $loop->iteration])
                    @endforeach
                </div>

                <!-- Empty Filter State -->
                <div id="catalog-empty-state" class="{{ $totalCount > 0 ? 'hidden' : '' }} py-16 md:py-24 text-center">
                    <div class="w-12 h-12 md:w-16 md:h-16 bg-white border border-stone-100 rounded-full flex items-center justify-center mx-auto mb-4 text-stone-300 shadow-sm">
                        <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <h3 class="text-base md:text-lg font-serif text-stone-900 mb-1 md:mb-2">No styles found</h3>
                    <p class="text-stone-500 text-xs md:text-sm mb-4 md:mb-6 font-light">We couldn't find anything matching your current filters.</p>
                    <button type="button" data-clear-filters class="text-[10px] md:text-xs font-bold uppercase tracking-widest text-rose-600 border-b border-rose-600 pb-1 hover:text-rose-800 transition">Clear all filters</button>
                </div>

            </div>
        </div>
    </div>

    <!-- MOBILE FILTER DRAWER -->
    <div id="mobile-filter-drawer" class="hidden fixed inset-0 z-50 lg:hidden">
        <div class="fixed inset-0 bg-stone-900/70 backdrop-blur-sm" data-close-filter-drawer></div>
        <div class="fixed inset-0 flex justify-end pointer-events-none">
            <div class="w-[85vw] max-w-sm h-[100dvh] bg-white flex flex-col shadow-2xl pointer-events-auto">
                <div class="px-5 py-5 flex justify-between items-center border-b border-stone-100 shrink-0">
                    <h2 class="text-xs font-bold uppercase tracking-[0.2em] text-stone-900">Filter By</h2>
                    <button type="button" data-close-filter-drawer class="text-stone-400 hover:text-rose-600 transition p-1 bg-stone-50 rounded-full">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto px-5 py-6 custom-scroll">
                    <div class="mb-8">
                        <h4 class="text-[10px] font-bold uppercase tracking-widest text-stone-400 mb-4">Styles</h4>
                        <div class="space-y-4">
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="mobile_filter_category" value="" checked data-filter-category class="form-radio text-rose-400 border-stone-300 h-4 w-4">
                                <span class="ml-3 text-xs text-stone-700 font-medium">All Styles</span>
                            </label>
                            @foreach($categories as $category)
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" name="mobile_filter_category" value="{{ \Illuminate\Support\Str::slug($category->name) }}" data-filter-category class="form-radio text-rose-400 border-stone-300 h-4 w-4">
                                    <span class="ml-3 text-xs text-stone-700 font-medium">{{ $category->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    @if(!empty($allSizes))
                        <div class="mb-8">
                            <h4 class="text-[10px] font-bold uppercase tracking-widest text-stone-400 mb-4">Size</h4>
                            <div class="flex flex-wrap gap-2">
                                @foreach($allSizes as $size)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="mobile_filter_size" value="{{ $size }}" data-filter-size class="sr-only peer">
                                        <div class="w-10 h-10 flex items-center justify-center border border-stone-200 text-xs font-medium text-stone-600 peer-checked:bg-stone-900 peer-checked:text-white transition">{{ $size }}</div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(!empty($allColors))
                        <div class="mb-8">
                            <h4 class="text-[10px] font-bold uppercase tracking-widest text-stone-400 mb-4">Color</h4>
                            <div class="flex flex-wrap gap-2">
                                @foreach($allColors as $color)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="mobile_filter_color" value="{{ $color }}" data-filter-color class="sr-only peer">
                                        <div class="px-4 py-2 border border-stone-200 text-xs font-medium text-stone-600 peer-checked:bg-stone-900 peer-checked:text-white transition">{{ $color }}</div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="mb-4">
                        <h4 class="text-[10px] font-bold uppercase tracking-widest text-stone-400 mb-4">Price Range</h4>
                        <div class="flex items-center gap-2">
                            <div class="relative flex-1">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-stone-400 text-sm">৳</span>
                                <input type="number" data-filter-min placeholder="Min" class="w-full bg-stone-50 border border-stone-200 pl-7 pr-2 py-3 text-xs focus:border-rose-300 focus:ring-0 text-stone-800">
                            </div>
                            <span class="text-stone-300">-</span>
                            <div class="relative flex-1">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-stone-400 text-sm">৳</span>
                                <input type="number" data-filter-max placeholder="Max" class="w-full bg-stone-50 border border-stone-200 pl-7 pr-2 py-3 text-xs focus:border-rose-300 focus:ring-0 text-stone-800">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-stone-100 p-4 flex gap-3 bg-white shrink-0">
                    <button type="button" data-clear-filters data-close-filter-drawer class="flex-1 bg-stone-100 text-stone-900 py-3.5 text-[10px] font-bold uppercase tracking-widest hover:bg-stone-200 transition">Clear</button>
                    <button type="button" data-close-filter-drawer class="flex-1 bg-stone-900 text-white py-3.5 text-[10px] font-bold uppercase tracking-widest hover:bg-rose-900 transition">Apply</button>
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
