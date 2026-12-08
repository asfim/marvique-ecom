@php
    $effectivePrice = $product->effective_price;
    $regularPrice = $product->regular_price;
    $isOnSale = $effectivePrice < $regularPrice;
    $isVariable = $product->is_variable;
    $inStock = $product->stock > 0;
    $categorySlug = $product->category ? \Illuminate\Support\Str::slug($product->category->name) : 'uncategorized';
    $categoryName = $product->category?->name ?? 'Collection';
    $attrGroups = $product->attribute_groups;
    $sizesCsv = implode(',', $attrGroups['Size'] ?? []);
    $colorsCsv = implode(',', $attrGroups['Color'] ?? []);
    $cardStyle = $cardStyle ?? 'home';
@endphp

@if($cardStyle === 'catalog')
    <div
        data-catalog-card
        data-order="{{ $loopIndex ?? $product->id }}"
        data-category="{{ $categorySlug }}"
        data-sizes="{{ $sizesCsv }}"
        data-colors="{{ $colorsCsv }}"
        data-price="{{ (int) round($effectivePrice) }}"
        class="group flex flex-col h-full bg-white p-2 md:p-3 border border-stone-100 hover:shadow-lg transition-all duration-300"
    >
        <a href="{{ route('product.details', $product->slug) }}" class="relative aspect-[4/5] bg-stone-50 mb-3 overflow-hidden block w-full shrink-0">
            <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover object-center mix-blend-multiply group-hover:scale-105 transition-transform duration-700 ease-out">
            <div class="absolute top-2 left-2 flex flex-col gap-1.5 z-10">
                @if(!$inStock)
                    <span class="bg-stone-900/90 backdrop-blur text-white text-[9px] font-medium px-2 py-0.5 uppercase tracking-widest">Sold Out</span>
                @else
                    @if($isOnSale)
                        <span class="bg-rose-100 text-rose-800 text-[9px] font-bold px-2 py-0.5 uppercase tracking-widest">Sale</span>
                    @endif
                    @if($product->is_free_shipping)
                        <span class="bg-emerald-600 text-white text-[8px] font-bold px-2 py-0.5 uppercase tracking-widest">Free Delivery</span>
                    @endif
                @endif
            </div>
            @if($inStock)
                <div class="absolute inset-x-0 bottom-0 p-3 translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-in-out hidden md:block">
                    @if($isVariable)
                        <div class="w-full bg-stone-900 text-white text-center text-[10px] font-bold uppercase tracking-widest py-2.5 hover:bg-rose-900 transition cursor-pointer">Select Options</div>
                    @else
                        <button
                            type="button"
                            data-quick-add
                            data-product-id="{{ $product->id }}"
                            data-product-name="{{ $product->name }}"
                            data-product-price="{{ $effectivePrice }}"
                            data-product-original-price="{{ $regularPrice }}"
                            data-product-image="{{ $product->primary_image_url }}"
                            data-free-shipping="{{ $product->is_free_shipping ? 'true' : 'false' }}"
                            class="w-full bg-stone-900 text-white text-center text-[10px] font-bold uppercase tracking-widest py-2.5 hover:bg-rose-900 transition"
                        >Quick Add</button>
                    @endif
                </div>
            @endif
        </a>
        <div class="flex flex-col flex-grow text-center">
            <a href="{{ route('product.details', $product->slug) }}" class="text-[10px] md:text-[11px] font-medium text-stone-800 leading-snug hover:text-rose-600 transition mb-1 line-clamp-2 min-h-[30px]">{{ $product->name }}</a>
            <div class="text-[11px] md:text-xs font-bold text-stone-900 mt-auto">
                @if($isVariable)
                    <span class="text-[9px] font-normal text-stone-500 mr-1">Starts from</span>
                    <span class="{{ $isOnSale ? 'text-rose-600 mr-1' : 'text-stone-900' }}">৳{{ number_format($effectivePrice, 0) }}</span>
                    @if($isOnSale)
                        <span class="text-stone-400 line-through text-[9px] md:text-[10px] font-normal">৳{{ number_format($regularPrice, 0) }}</span>
                    @endif
                @elseif($isOnSale)
                    <span class="text-rose-600 mr-1">৳{{ number_format($effectivePrice, 0) }}</span>
                    <span class="text-stone-400 line-through text-[9px] md:text-[10px] font-normal">৳{{ number_format($regularPrice, 0) }}</span>
                @else
                    <span class="text-stone-900">৳{{ number_format($effectivePrice, 0) }}</span>
                @endif
            </div>
            <div class="mt-2 md:hidden">
                @if(!$inStock)
                    <button disabled class="w-full border border-stone-100 text-stone-400 bg-stone-50 text-center text-[9px] font-bold uppercase tracking-widest py-2 cursor-not-allowed">Sold Out</button>
                @elseif($isVariable)
                    <a href="{{ route('product.details', $product->slug) }}" class="block w-full border border-stone-300 bg-stone-50 text-stone-800 text-center text-[9px] font-bold uppercase tracking-widest py-2 active:bg-stone-200 transition">Options</a>
                @else
                    <button
                        type="button"
                        data-quick-add
                        data-product-id="{{ $product->id }}"
                        data-product-name="{{ $product->name }}"
                        data-product-price="{{ $effectivePrice }}"
                        data-product-original-price="{{ $regularPrice }}"
                        data-product-image="{{ $product->primary_image_url }}"
                        data-free-shipping="{{ $product->is_free_shipping ? 'true' : 'false' }}"
                        class="w-full border border-stone-300 bg-stone-50 text-stone-800 text-center text-[9px] font-bold uppercase tracking-widest py-2 active:bg-stone-200 transition"
                    >Add to Cart</button>
                @endif
            </div>
        </div>
    </div>
@else
    @php
        $discountPercent = ($isOnSale && $regularPrice > 0)
            ? (int) round((($regularPrice - $effectivePrice) / $regularPrice) * 100)
            : 0;
        $avgRating = ($product->reviews_count ?? 0) > 0 && ! empty($product->reviews_avg_rating)
            ? round((float) $product->reviews_avg_rating, 1)
            : 4.9;
        $fullStars = (int) round($avgRating);
    @endphp
    <div data-home-product data-category="{{ $categorySlug }}" class="mv-prod-card">
        <div class="mv-prod-media">
            <a href="{{ route('product.details', $product->slug) }}" class="mv-prod-img-link" aria-label="{{ $product->name }}">
                <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="mv-prod-img" loading="lazy">
            </a>

            @if(!$inStock)
                <span class="mv-prod-badge mv-prod-badge-dark">Sold Out</span>
            @elseif($isOnSale)
                <span class="mv-prod-badge">
                    {{ $discountPercent > 0 ? '-' . $discountPercent . '%' : 'SALE' }}
                </span>
            @elseif($product->is_free_shipping)
                <span class="mv-prod-badge mv-prod-badge-dark">Free Delivery</span>
            @endif

            <button
                type="button"
                class="mv-prod-wish"
                data-wish-btn
                data-product-id="{{ $product->id }}"
                data-product-name="{{ $product->name }}"
                aria-label="Save {{ $product->name }} to wishlist"
                title="Save to Wishlist"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </button>
        </div>

        <div class="mv-prod-body">
            <a href="{{ route('product.details', $product->slug) }}" class="mv-prod-title" title="{{ $product->name }}">
                {{ $product->name }}
            </a>

            <div class="mv-prod-rating" aria-label="Rated {{ number_format($avgRating, 1) }} out of 5">
                <span class="mv-prod-stars" aria-hidden="true">
                    @for($s = 1; $s <= 5; $s++)
                        <svg class="mv-prod-star {{ $s <= $fullStars ? 'is-filled' : '' }}" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                    @endfor
                </span>
                <span class="mv-prod-rating-num">({{ number_format($avgRating, 1) }})</span>
            </div>

            <div class="mv-prod-bottom">
                <div class="mv-prod-price-wrap">
                    <span class="mv-prod-price">৳{{ number_format($effectivePrice, 0) }}</span>
                    @if($isOnSale)
                        <span class="mv-prod-old-price">৳{{ number_format($regularPrice, 0) }}</span>
                    @endif
                </div>

                @if(!$inStock)
                    <button type="button" disabled class="mv-prod-cart-btn is-disabled" title="Sold Out" aria-label="Sold Out">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                    </button>
                @elseif($isVariable)
                    <a href="{{ route('product.details', $product->slug) }}" class="mv-prod-cart-btn" title="Select Options" aria-label="Select options for {{ $product->name }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                    </a>
                @else
                    <button
                        type="button"
                        class="mv-prod-cart-btn"
                        data-quick-add
                        data-product-id="{{ $product->id }}"
                        data-product-name="{{ $product->name }}"
                        data-product-category="{{ $categoryName }}"
                        data-product-price="{{ $effectivePrice }}"
                        data-product-original-price="{{ $regularPrice }}"
                        data-product-image="{{ $product->primary_image_url }}"
                        data-free-shipping="{{ $product->is_free_shipping ? 'true' : 'false' }}"
                        title="Add to Cart"
                        aria-label="Add {{ $product->name }} to cart"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                    </button>
                @endif
            </div>
        </div>
    </div>
@endif
