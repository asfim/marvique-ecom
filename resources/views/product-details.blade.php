@extends('layouts.app')

@section('title', $product->name)

@section('content')
@php
    $effectivePrice = $product->effective_price;
    $regularPrice = $product->regular_price;
    $isOnSale = $effectivePrice < $regularPrice;
    $inStock = $product->stock > 0;
    $galleryUrls = $product->gallery_image_urls;
    $attrGroups = $product->attribute_groups;
    $hasSizeAttr = array_key_exists('Size', $attrGroups);
    $sizeChartRows = \App\Http\Controllers\Admin\SizeChartController::resolveForProduct($product, $hasSizeAttr);
    $hasSizeChart = count($sizeChartRows) > 0;
    $categoryName = $product->category?->name ?? 'Collection';
    $hasVideo = $product->has_video;
    $productVideoUrl = $product->video_url;
    $youtubeEmbedUrl = $product->youtube_embed_url;
    $videoThumbPoster = $productVideoUrl
        ? $product->primary_image_url
        : ($product->youtube_thumbnail_url ?: $product->primary_image_url);

    $variantImageMap = [];
    if (is_array($product->variants)) {
        foreach ($product->variants as $v) {
            if (! is_array($v) || empty($v['image']) || empty($v['combo']) || ! is_array($v['combo'])) {
                continue;
            }
            if (isset($v['active']) && ! $v['active']) {
                continue;
            }
            $vUrl = (str_starts_with((string) $v['image'], 'http://') || str_starts_with((string) $v['image'], 'https://'))
                ? (string) $v['image']
                : asset('storage/' . ltrim((string) $v['image'], '/'));
            if (! isset($variantImageMap[$vUrl])) {
                $variantImageMap[$vUrl] = $v['combo'];
            }
        }
    }

    $galleryItems = [];
    foreach ($galleryUrls as $imgUrl) {
        $combo = $variantImageMap[$imgUrl] ?? null;
        $galleryItems[] = [
            'url' => $imgUrl,
            'combo' => $combo,
            'label' => is_array($combo) ? implode(' · ', array_values($combo)) : null,
        ];
    }
@endphp

<div
    id="product-details-page"
    data-product-id="{{ $product->id }}"
    data-product-name="{{ $product->name }}"
    data-product-price="{{ $effectivePrice }}"
    data-product-original-price="{{ $regularPrice }}"
    data-product-image="{{ $product->primary_image_url }}"
    data-free-shipping="{{ $product->is_free_shipping ? 'true' : 'false' }}"
    data-in-stock="{{ $inStock ? 'true' : 'false' }}"
    data-variants='@json($product->variants ?? [])'
    class="bg-[#FAF9F6] min-h-screen py-8 pb-28 md:py-12 font-sans"
>
    <div class="container mx-auto md:px-8">

        <!-- Breadcrumb -->
        <nav class="text-[10px] uppercase tracking-[0.2em] px-4 md:px-1 text-stone-400 mb-6">
            <a href="{{ route('home') }}" class="hover:text-rose-600 transition">Home</a>
            <span class="mx-2">/</span>
            @if($product->category)
                <a href="{{ route('category.products', $product->category->id) }}" class="hover:text-rose-600 transition">{{ $categoryName }}</a>
                <span class="mx-2">/</span>
            @endif
            <span class="text-stone-900 font-bold">{{ $product->name }}</span>
        </nav>

        <!-- Main Product Section -->
        <div class="flex flex-col lg:flex-row gap-8 lg:gap-16 bg-white p-1 md:p-10 border border-stone-200 shadow-sm">

            <!-- Left: Media Gallery (Video First if Available, then Images) -->
            <div class="w-full lg:w-1/2">
                <div class="mb-4 bg-stone-50 overflow-hidden border border-stone-100 aspect-[4/5] flex items-center justify-center relative">
                    @if($hasVideo)
                        <div id="pd-main-video-wrap" class="w-full h-full bg-black">
                            @if($productVideoUrl)
                                <video id="pd-main-video" autoplay muted loop playsinline controls class="w-full h-full object-cover">
                                    <source src="{{ $productVideoUrl }}">
                                </video>
                            @elseif($youtubeEmbedUrl)
                                <iframe
                                    id="pd-main-youtube"
                                    src="{{ $youtubeEmbedUrl }}"
                                    data-embed-src="{{ $youtubeEmbedUrl }}"
                                    title="{{ $product->name }} Video"
                                    class="w-full h-full border-0"
                                    allow="autoplay; encrypted-media; picture-in-picture"
                                    allowfullscreen
                                ></iframe>
                            @endif
                        </div>
                    @endif
                    <img id="pd-main-image" src="{{ $galleryUrls[0] }}" alt="{{ $product->name }}" class="{{ $hasVideo ? 'hidden ' : '' }}w-full h-full object-cover object-center mix-blend-multiply transition duration-500">
                    <div class="absolute top-3 left-3 flex flex-col gap-1 z-10 pointer-events-none">
                        @if(!$inStock)
                            <span class="bg-stone-900/90 text-white text-[9px] font-bold px-2.5 py-1 uppercase tracking-widest shadow">Sold Out</span>
                        @elseif($isOnSale)
                            <span class="bg-rose-100 text-rose-800 text-[9px] font-bold px-2.5 py-1 uppercase tracking-widest shadow">Sale</span>
                        @endif
                    </div>
                </div>

                @if($hasVideo || count($galleryItems) > 1)
                    <div class="flex items-start gap-2.5 overflow-x-auto py-1 custom-scroll px-2 md:px-0">
                        @if($hasVideo)
                            <button
                                type="button"
                                data-gallery-video="true"
                                title="Play Product Video"
                                class="flex-shrink-0 w-20 border border-stone-900 hover:border-stone-900 overflow-hidden transition flex flex-col bg-white"
                            >
                                <div class="w-full h-20 overflow-hidden bg-stone-900 relative flex items-center justify-center">
                                    @if($productVideoUrl)
                                        <video
                                            id="pd-video-thumb-preview"
                                            src="{{ $productVideoUrl }}#t=0.5"
                                            muted
                                            playsinline
                                            preload="metadata"
                                            class="w-full h-full object-cover opacity-85 pointer-events-none"
                                        ></video>
                                    @else
                                        <img src="{{ $videoThumbPoster }}" alt="Product Video" class="w-full h-full object-cover opacity-80">
                                    @endif
                                    <span class="absolute inset-0 flex items-center justify-center">
                                        <span class="w-7 h-7 rounded-full bg-black/75 text-white flex items-center justify-center shadow">
                                            <svg class="w-3.5 h-3.5 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                        </span>
                                    </span>
                                </div>
                                <span class="block w-full text-[9px] font-bold uppercase tracking-wider text-white bg-stone-900 border-t border-stone-800 px-1 py-0.5 truncate text-center">
                                    Video
                                </span>
                            </button>
                        @endif
                        @foreach($galleryItems as $index => $item)
                            <button
                                type="button"
                                data-gallery-thumb="{{ $item['url'] }}"
                                @if(!empty($item['combo']))
                                    data-variant-combo='@json($item['combo'])'
                                    title="{{ $item['label'] }}"
                                @endif
                                class="flex-shrink-0 w-20 border {{ (!$hasVideo && $index === 0) ? 'border-stone-900' : 'border-stone-200' }} hover:border-stone-900 overflow-hidden transition flex flex-col bg-white"
                            >
                                <div class="w-full h-20 overflow-hidden bg-stone-50">
                                    <img src="{{ $item['url'] }}" alt="{{ $item['label'] ?: ('Thumbnail ' . ($index + 1)) }}" class="w-full h-full object-cover mix-blend-multiply">
                                </div>
                                @if(!empty($item['label']))
                                    <span class="block w-full text-[9px] font-bold uppercase tracking-wider text-stone-700 bg-stone-50 border-t border-stone-200 px-1 py-0.5 truncate text-center">
                                        {{ $item['label'] }}
                                    </span>
                                @endif
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Right: Product Info & Actions -->
            <div class="w-full lg:w-1/2 flex px-4 flex-col justify-between">
                <div>
                    <p class="text-[10px] text-stone-400 font-bold uppercase tracking-[0.2em] mb-2">{{ $categoryName }}</p>
                    <h1 class="text-2xl md:text-3xl font-serif text-stone-900 mb-3 leading-snug">{{ $product->name }}</h1>

                    <!-- Price Display -->
                    <div class="mb-1 flex items-baseline space-x-3">
                        @if($product->is_variable)
                            <span id="pd-price-prefix" class="text-xs text-stone-500 font-medium">Starts from</span>
                        @endif
                        <span id="pd-price-current" class="text-2xl font-bold text-stone-900">৳{{ number_format($effectivePrice, 0) }}</span>
                        <span id="pd-price-regular" class="{{ $isOnSale ? '' : 'hidden' }} text-xs text-stone-400 line-through">৳{{ number_format($regularPrice, 0) }}</span>
                    </div>

                    @if($product->is_free_shipping)
                        <span class="inline-flex mb-4 items-center bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold uppercase tracking-widest px-2.5 py-1">
                            🚚 Free Delivery
                        </span>
                    @endif

                    @if(!empty($product->short_description))
                        <div class="rich-text-content text-stone-600 text-xs md:text-sm mb-6 leading-relaxed font-light mt-2">
                            {!! $product->short_description !!}
                        </div>
                    @endif

                    @if($hasSizeChart)
                        <!-- Dynamic Size Chart Trigger Button -->
                        <div class="mb-4">
                            <button
                                type="button"
                                data-open-size-chart
                                class="group size-chart-btn-glow relative overflow-hidden inline-flex items-center gap-2 px-3.5 py-2 rounded-md border border-stone-900 bg-stone-900 text-white text-xs font-bold uppercase tracking-wider shadow-sm hover:bg-rose-700 hover:border-rose-700 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 cursor-pointer"
                            >
                                <span class="size-chart-btn-shimmer pointer-events-none absolute inset-y-0 left-0 w-1/3 bg-white/20"></span>
                                <svg class="w-4 h-4 relative z-10 text-amber-300 group-hover:text-white group-hover:rotate-12 group-hover:scale-110 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h10"></path>
                                </svg>
                                <span class="relative z-10 no-underline">
                                    View Size Chart
                                </span>
                            </button>
                        </div>
                    @endif

                    @if(!empty($attrGroups))
                        <!-- Variation Selectors -->
                        <div id="variation-selector-box" class="mb-6 space-y-4">
                            @foreach($attrGroups as $attrName => $values)
                                <div data-attr-group="{{ $attrName }}">
                                    <label class="block text-[10px] font-bold uppercase tracking-widest text-stone-900 mb-2">
                                        Select {{ $attrName }} *
                                        <span data-selected-label="{{ $attrName }}" class="text-stone-500 font-semibold normal-case tracking-normal ml-1"></span>
                                    </label>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($values as $valIndex => $val)
                                            <label class="cursor-pointer">
                                                <input
                                                    type="radio"
                                                    name="attr_{{ $attrName }}"
                                                    data-attr-name="{{ $attrName }}"
                                                    value="{{ $val }}"
                                                    {{ $valIndex === 0 ? 'checked' : '' }}
                                                    class="peer sr-only"
                                                >
                                                <div class="px-4 py-2 border border-stone-200 text-xs font-medium text-stone-700 peer-checked:bg-stone-900 peer-checked:text-white peer-checked:border-stone-900 hover:border-stone-400 transition">
                                                    {{ $val }}
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Add to Cart & Buy Now Form Actions -->
                <div class="mt-4 border-t border-stone-100 pt-5">
                    <div id="pd-error-alert" class="hidden text-rose-600 text-xs font-bold mb-3 bg-rose-50 p-2.5 border border-rose-100"></div>
                    <div id="pd-success-alert" class="hidden text-emerald-700 text-xs font-bold mb-3 bg-emerald-50 p-2.5 border border-emerald-100 flex items-center justify-between">
                        <span>Added to your shopping bag!</span>
                        <a href="{{ route('cart') }}" class="underline font-black uppercase tracking-wider text-[10px] ml-2">View Bag →</a>
                    </div>

                    @if($inStock)
                        <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
                            <div class="flex items-center border border-stone-300 h-12 w-full sm:w-28 bg-white shrink-0">
                                <button type="button" data-qty-dec class="w-9 h-full text-stone-600 hover:bg-stone-100 font-bold transition">-</button>
                                <input id="pd-qty-input" type="number" value="1" min="1" max="{{ $product->stock }}" class="w-full h-full text-center border-none focus:ring-0 text-stone-900 text-xs font-bold p-0 m-0">
                                <button type="button" data-qty-inc class="w-9 h-full text-stone-600 hover:bg-stone-100 font-bold transition">+</button>
                            </div>

                            <button type="button" data-add-to-bag class="w-full sm:flex-1 h-12 border border-stone-900 bg-white text-stone-900 text-[10px] font-bold uppercase tracking-[0.2em] hover:bg-stone-900 hover:text-white transition flex items-center justify-center">
                                Add to Bag
                            </button>

                            <button type="button" data-buy-now class="w-full sm:flex-1 h-12 bg-rose-700 text-white text-[10px] font-bold uppercase tracking-[0.2em] shadow-sm hover:bg-rose-800 transition flex items-center justify-center">
                                ⚡ Buy Now
                            </button>
                        </div>
                    @else
                        <div class="bg-stone-100 text-stone-600 text-xs font-bold uppercase tracking-widest py-4 text-center border border-stone-200">
                            Currently Out of Stock
                        </div>
                    @endif
                </div>

                <!-- Trust Features -->
                <div class="grid grid-cols-3 gap-2 mt-6 pt-5 border-t border-stone-100 text-center">
                    <div class="p-2.5 bg-stone-50 border border-stone-100">
                        <svg class="w-4 h-4 mx-auto mb-1 text-stone-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span class="text-[8px] font-bold uppercase tracking-wider text-stone-700 block">Cash On Delivery</span>
                    </div>
                    <div class="p-2.5 bg-stone-50 border border-stone-100">
                        <svg class="w-4 h-4 mx-auto mb-1 text-stone-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        <span class="text-[8px] font-bold uppercase tracking-wider text-stone-700 block">Easy Return</span>
                    </div>
                    <div class="p-2.5 bg-stone-50 border border-stone-100">
                        <svg class="w-4 h-4 mx-auto mb-1 text-stone-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                        <span class="text-[8px] font-bold uppercase tracking-wider text-stone-700 block">Secure Shipping</span>
                    </div>
                </div>

                <!-- Meta info -->
                <div class="border-t border-stone-100 mt-5 pt-3 space-y-1 text-[10px] text-stone-400 uppercase tracking-widest">
                    <p><span class="font-bold text-stone-700">SKU:</span> <span id="pd-sku-display">{{ $product->sku ?: 'MRV-' . str_pad((string) $product->id, 3, '0', STR_PAD_LEFT) }}</span></p>
                    <p><span class="font-bold text-stone-700">Category:</span> {{ $categoryName }}</p>
                </div>
            </div>
        </div>

        <!-- Full HTML Description Section -->
        @if(!empty($product->description) || !empty($product->specifications))
            <div class="mt-8 bg-white p-6 md:p-10 border border-stone-200 shadow-sm">
                <h2 class="text-xs font-bold uppercase tracking-[0.2em] text-stone-900 mb-5 border-b border-stone-100 pb-3">Product Details &amp; Specifications</h2>
                @if(!empty($product->description))
                    <div class="rich-text-content text-stone-700 text-sm md:text-base leading-relaxed font-light">
                        {!! $product->description !!}
                    </div>
                @endif

                @if(is_array($product->specifications) && count($product->specifications))
                    <div class="mt-6 border-t border-stone-100 pt-6 grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                        @foreach($product->specifications as $spec)
                            <div class="flex justify-between py-2 border-b border-stone-100">
                                <span class="font-bold uppercase tracking-wider text-stone-500">{{ $spec['label'] ?? '' }}</span>
                                <span class="text-stone-900 font-medium">{{ $spec['value'] ?? '' }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        <!-- CUSTOMER REVIEWS SECTION -->
        <div id="reviews" class="mt-8 bg-white p-6 md:p-10 border border-stone-200 shadow-sm">
            <h2 class="text-xs font-bold uppercase tracking-[0.2em] text-stone-900 mb-6 border-b border-stone-100 pb-3">
                Customer Reviews ({{ $product->reviews->count() }})
            </h2>

            @if(session('success'))
                <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold px-4 py-3">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold px-4 py-3">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($product->reviews->isNotEmpty())
                @php $initialReviewLimit = 5; @endphp
                <div id="pd-reviews-list" class="space-y-4 mb-6">
                    @foreach($product->reviews as $revIndex => $review)
                        <div data-review-item class="border-b border-stone-100 pb-4 {{ $revIndex >= $initialReviewLimit ? 'hidden' : '' }}">
                            <div class="flex items-center justify-between mb-1">
                                <div class="flex items-center gap-2">
                                    <p class="text-xs font-bold uppercase tracking-wider text-stone-900">{{ $review->name ?? 'Verified Customer' }}</p>
                                    @if($review->created_at)
                                        <span class="text-[10px] text-stone-400">{{ $review->created_at->diffForHumans() }}</span>
                                    @endif
                                </div>
                                <span class="text-[10px] text-amber-600 font-bold">{{ str_repeat('★', (int) $review->rating) }}</span>
                            </div>
                            <p class="text-xs text-stone-600 leading-relaxed">{{ $review->comment }}</p>
                        </div>
                    @endforeach
                </div>

                @if($product->reviews->count() > $initialReviewLimit)
                    <div class="mb-8">
                        <button
                            type="button"
                            id="pd-toggle-reviews-btn"
                            data-initial-limit="{{ $initialReviewLimit }}"
                            data-step="5"
                            class="border border-stone-300 bg-white text-stone-800 px-5 py-2 text-[10px] font-bold uppercase tracking-[0.18em] hover:border-stone-900 hover:bg-stone-900 hover:text-white transition"
                        >
                            Show More Reviews ({{ $product->reviews->count() - $initialReviewLimit }} more)
                        </button>
                    </div>
                @endif
            @else
                <p class="text-xs text-stone-500 mb-6">Be the first to share your review for this piece.</p>
            @endif

            <form action="{{ route('product.review.store', $product) }}" method="POST" class="space-y-4 max-w-xl">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-stone-600 mb-1.5">Your Name</label>
                        <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" required class="w-full bg-stone-50 border border-stone-200 px-3 py-2.5 text-xs text-stone-900 focus:border-stone-900 focus:ring-0">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-stone-600 mb-1.5">Rating</label>
                        <select name="rating" required class="w-full bg-stone-50 border border-stone-200 px-3 py-2.5 text-xs text-stone-900 focus:border-stone-900 focus:ring-0">
                            <option value="5">5 Stars — Excellent</option>
                            <option value="4">4 Stars — Very Good</option>
                            <option value="3">3 Stars — Good</option>
                            <option value="2">2 Stars — Fair</option>
                            <option value="1">1 Star — Poor</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-stone-600 mb-1.5">Your Review</label>
                    <textarea name="comment" rows="3" required placeholder="Share your experience with the fit, fabric, and quality..." class="w-full bg-stone-50 border border-stone-200 px-3 py-2.5 text-xs text-stone-900 focus:border-stone-900 focus:ring-0">{{ old('comment') }}</textarea>
                </div>
                <button type="submit" class="bg-stone-900 text-white px-6 py-3 text-[10px] font-bold uppercase tracking-[0.2em] hover:bg-rose-900 transition">
                    Submit Review
                </button>
            </form>
        </div>

        <!-- RELATED PRODUCTS SECTION -->
        @if($relatedProducts->isNotEmpty())
            <div class="mt-12 px-4 md:px-0">
                <h2 class="text-xl md:text-2xl font-serif text-stone-900 text-center mb-8">You May Also Like</h2>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($relatedProducts as $rel)
                        @php
                            $relEff = $rel->effective_price;
                            $relReg = $rel->regular_price;
                            $relSale = $relEff < $relReg;
                        @endphp
                        <div class="group flex flex-col h-full bg-white p-2 border border-stone-200 hover:shadow-md transition-all duration-300">
                            <a href="{{ route('product.details', $rel->slug) }}" class="relative aspect-[4/5] bg-stone-50 mb-2.5 overflow-hidden block w-full shrink-0">
                                <img src="{{ $rel->primary_image_url }}" alt="{{ $rel->name }}" class="w-full h-full object-cover mix-blend-multiply group-hover:scale-105 transition-transform duration-700 ease-out">
                                @if($relSale)
                                    <div class="absolute top-2 left-2 flex flex-col gap-1 z-10">
                                        <span class="bg-rose-100 text-rose-800 text-[9px] font-bold px-2.5 py-1 uppercase tracking-widest shadow">Sale</span>
                                    </div>
                                @endif
                            </a>
                            <div class="flex flex-col flex-grow text-center">
                                <a href="{{ route('product.details', $rel->slug) }}" class="text-[11px] font-medium text-stone-900 hover:text-rose-600 transition mb-1 line-clamp-1 uppercase tracking-wider">{{ $rel->name }}</a>
                                <div class="text-[11px] font-bold text-stone-900 mt-auto">
                                    @if($relSale)
                                        <span class="text-rose-600 mr-1">৳{{ number_format($relEff, 0) }}</span>
                                        <span class="text-stone-400 line-through text-[9px]">৳{{ number_format($relReg, 0) }}</span>
                                    @else
                                        <span>৳{{ number_format($relEff, 0) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>

    @if($hasSizeChart)
        <!-- DYNAMIC SIZE CHART DRAWER -->
        <div id="size-chart-drawer" class="hidden fixed inset-0 z-[999] flex justify-end" role="dialog" aria-modal="true" aria-label="Size Chart">
            <div data-close-size-chart class="fixed inset-0 bg-stone-950/60 backdrop-blur-[1px]"></div>
            <div class="relative z-10 w-full max-w-md bg-white h-full shadow-2xl border-l border-stone-200 flex flex-col justify-between overflow-y-auto">
                <div>
                    <div class="flex items-center justify-between px-6 py-4 border-b border-stone-200 bg-stone-900 text-white">
                        <div>
                            <p class="text-[10px] uppercase tracking-[0.2em] text-stone-300">{{ $categoryName }}</p>
                            <h3 class="text-base font-serif tracking-wide">Size Chart</h3>
                        </div>
                        <button type="button" data-close-size-chart class="w-8 h-8 flex items-center justify-center rounded-full text-stone-300 hover:text-white hover:bg-stone-800 transition text-xl leading-none cursor-pointer" aria-label="Close Size Chart">&times;</button>
                    </div>

                    <div class="p-6">
                        <p class="text-xs font-semibold text-center text-stone-800 bg-stone-100 border border-stone-200 py-2.5 px-3 mb-5">
                            Click any row below to select that size automatically
                        </p>

                        <div class="overflow-x-auto border border-stone-200">
                            <table class="w-full text-center border-collapse text-xs">
                                <thead>
                                    <tr class="bg-stone-900 text-white uppercase tracking-wider text-[10px]">
                                        <th class="py-3 px-3 border-b border-stone-800">Size</th>
                                        <th class="py-3 px-3 border-b border-stone-800">Chest<br><span class="font-normal text-stone-300">(Inches)</span></th>
                                        <th class="py-3 px-3 border-b border-stone-800">Length<br><span class="font-normal text-stone-300">(Inches)</span></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-stone-200">
                                    @foreach($sizeChartRows as $rowIdx => $scRow)
                                        <tr data-hoodie-size="{{ $scRow['size'] }}" class="cursor-pointer transition {{ $rowIdx === 0 ? 'bg-rose-50 text-rose-900 font-bold' : 'bg-white text-stone-800 hover:bg-stone-100' }}">
                                            <td class="py-3 px-3 font-bold">{{ $scRow['size'] }}</td>
                                            <td class="py-3 px-3">{{ $scRow['chest'] ?? '—' }}</td>
                                            <td class="py-3 px-3">{{ $scRow['length'] ?? '—' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <p class="text-[11px] text-stone-500 text-center mt-4">
                            All measurements are in inches. Measurements may vary by &plusmn;0.5&quot;.
                        </p>
                    </div>
                </div>

                <div class="p-4 border-t border-stone-200 bg-stone-50 flex justify-end">
                    <button type="button" data-close-size-chart class="px-5 py-2.5 bg-stone-900 text-white text-[10px] font-bold uppercase tracking-widest hover:bg-stone-800 transition cursor-pointer">Close</button>
                </div>
            </div>
        </div>
    @endif

    @if($inStock)
        <!-- MOBILE STICKY BOTTOM BAR (Add to Bag + Buy Now) -->
        <div class="fixed bottom-0 inset-x-0 z-50 bg-white border-t border-stone-200 px-3 py-2.5 shadow-[0_-8px_25px_-5px_rgba(0,0,0,0.1)] md:hidden">
            <div class="flex items-center gap-2.5">
                <div class="flex items-center border border-stone-300 h-11 w-20 bg-stone-50 shrink-0">
                    <button type="button" data-qty-dec class="w-6 h-full text-stone-700 font-bold text-xs flex items-center justify-center">-</button>
                    <span id="pd-mobile-qty" class="w-full text-center text-xs font-bold text-stone-900">1</span>
                    <button type="button" data-qty-inc class="w-6 h-full text-stone-700 font-bold text-xs flex items-center justify-center">+</button>
                </div>

                <button type="button" data-add-to-bag class="flex-1 h-11 border border-stone-900 bg-white text-stone-900 text-[10px] font-bold uppercase tracking-widest active:bg-stone-100 transition flex items-center justify-center">
                    Add to Bag
                </button>

                <button type="button" data-buy-now class="flex-1 h-11 bg-rose-700 text-white text-[10px] font-bold uppercase tracking-widest active:bg-rose-900 transition flex items-center justify-center shadow-sm">
                    ⚡ Buy Now
                </button>
            </div>
        </div>
    @endif
</div>
@endsection

@push('tracking')
<script>
    window.MARVIQUE_PAGE_TRACKING = {
        page: 'product',
        pvEventId: @json('pv_' . uniqid() . '_' . time()),
        vcEventId: @json('vc_' . $product->id . '_' . uniqid()),
        product: {
            id: @json((string) ($product->sku ?: $product->id)),
            name: @json($product->name),
            category: @json($categoryName),
            price: Number({{ (float) $effectivePrice }})
        }
    };
</script>
@endpush
