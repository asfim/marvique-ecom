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
    <div data-home-product data-category="{{ $categorySlug }}" class="mv-dark-prod-card">
        <div class="mv-dark-prod-media">
            <a href="{{ route('product.details', $product->slug) }}" class="mv-dark-prod-img-link" aria-label="{{ $product->name }}">
                <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="mv-dark-prod-img" loading="lazy">
            </a>

            <div class="mv-dark-prod-badges">
                @if(!$inStock)
                    <span class="mv-dark-badge mv-dark-badge-sold">Sold Out</span>
                @else
                    @if($isOnSale)
                        <span class="mv-dark-badge mv-dark-badge-sale">Sale</span>
                    @endif
                    @if($product->is_free_shipping)
                        <span class="mv-dark-badge mv-dark-badge-ship">Free Delivery</span>
                    @endif
                @endif
            </div>

            @if($inStock)
                <div class="mv-dark-prod-hover-bar">
                    @if($isVariable)
                        <a href="{{ route('product.details', $product->slug) }}" class="mv-dark-prod-hover-btn">
                            Select Options
                        </a>
                    @else
                        <button
                            type="button"
                            class="mv-dark-prod-hover-btn"
                            data-quick-add
                            data-product-id="{{ $product->id }}"
                            data-product-name="{{ $product->name }}"
                            data-product-category="{{ $categoryName }}"
                            data-product-price="{{ $effectivePrice }}"
                            data-product-original-price="{{ $regularPrice }}"
                            data-product-image="{{ $product->primary_image_url }}"
                            data-free-shipping="{{ $product->is_free_shipping ? 'true' : 'false' }}"
                        >
                            Quick Add
                        </button>
                    @endif
                </div>
            @endif
        </div>

        <div class="mv-dark-prod-body">
            <span class="mv-dark-prod-cat">{{ $categoryName }}</span>
            <a href="{{ route('product.details', $product->slug) }}" class="mv-dark-prod-title" title="{{ $product->name }}">
                {{ $product->name }}
            </a>
            <div class="mv-dark-prod-price-row">
                @if($isVariable)
                    <span class="mv-dark-prod-prefix">Starts from</span>
                @endif
                <span class="mv-dark-prod-price">৳{{ number_format($effectivePrice, 0) }}</span>
                @if($isOnSale)
                    <span class="mv-dark-prod-old">৳{{ number_format($regularPrice, 0) }}</span>
                @endif
            </div>
        </div>
    </div>
@endif
