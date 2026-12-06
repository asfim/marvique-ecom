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
    <div data-home-product data-category="{{ $categorySlug }}" class="group relative flex flex-col h-full bg-white p-2 md:p-3 hover:shadow-[0_10px_40px_-15px_rgba(0,0,0,0.05)] transition-shadow duration-300">
        <a href="{{ route('product.details', $product->slug) }}" class="relative aspect-[4/5] bg-slate-50 mb-4 overflow-hidden block shrink-0">
            <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover mix-blend-multiply group-hover:scale-105 transition-transform duration-700 ease-out">
            <div class="absolute top-2 left-2 flex flex-col gap-1 z-10">
                @if(!$inStock)
                    <span class="bg-stone-900/90 backdrop-blur text-white text-[9px] font-medium px-2.5 py-1 uppercase tracking-widest">Sold Out</span>
                @else
                    @if($isOnSale)
                        <span class="bg-amber-100 text-amber-900 text-[9px] font-bold px-2.5 py-1 uppercase tracking-widest">Sale</span>
                    @endif
                    @if($product->is_free_shipping)
                        <span class="bg-emerald-700 text-white text-[8px] font-bold px-2 py-0.5 uppercase tracking-widest">Free Delivery</span>
                    @endif
                @endif
            </div>
            @if($inStock)
                <div class="absolute bottom-0 left-0 w-full translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-in-out hidden md:block">
                    @if($isVariable)
                        <div class="w-full bg-slate-900/90 backdrop-blur text-white text-center text-[10px] font-medium uppercase tracking-widest py-3.5 hover:bg-slate-950 transition cursor-pointer">
                            Select Options
                        </div>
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
                            class="w-full bg-slate-900/90 backdrop-blur text-white text-center text-[10px] font-medium uppercase tracking-widest py-3.5 hover:bg-slate-950 transition"
                        >
                            Quick Add
                        </button>
                    @endif
                </div>
            @endif
        </a>
        <div class="flex flex-col flex-grow text-center px-1">
            <p class="text-[9px] md:text-[10px] text-slate-400 uppercase tracking-[0.2em] mb-1.5">{{ $categoryName }}</p>
            <a href="{{ route('product.details', $product->slug) }}" class="text-xs md:text-sm font-medium text-slate-800 tracking-wide leading-tight hover:text-amber-600 transition mb-2 line-clamp-2">
                {{ $product->name }}
            </a>
            <div class="text-xs md:text-sm font-medium text-slate-900 mt-auto">
                @if($isVariable)
                    <span class="text-[9px] font-normal text-slate-500 mr-1">Starts from</span>
                    <span class="{{ $isOnSale ? 'text-amber-700 mr-1' : '' }}">৳{{ number_format($effectivePrice, 0) }}</span>
                    @if($isOnSale)
                        <span class="text-slate-400 line-through text-[10px]">৳{{ number_format($regularPrice, 0) }}</span>
                    @endif
                @elseif($isOnSale)
                    <span class="text-amber-700 mr-2">৳{{ number_format($effectivePrice, 0) }}</span>
                    <span class="text-slate-400 line-through text-[10px]">৳{{ number_format($regularPrice, 0) }}</span>
                @else
                    <span>৳{{ number_format($effectivePrice, 0) }}</span>
                @endif
            </div>
            <div class="mt-4 md:hidden pt-3 border-t border-slate-100">
                @if(!$inStock)
                    <button disabled class="block w-full border border-slate-100 text-slate-400 bg-slate-50 text-center text-[10px] font-medium uppercase tracking-widest py-2.5 cursor-not-allowed">Sold Out</button>
                @elseif($isVariable)
                    <a href="{{ route('product.details', $product->slug) }}" class="block w-full border border-slate-200 text-slate-700 text-center text-[10px] font-medium uppercase tracking-widest py-2.5 active:bg-slate-100 transition">
                        Options
                    </a>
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
                        class="w-full border border-slate-200 text-slate-700 text-center text-[10px] font-medium uppercase tracking-widest py-2.5 active:bg-slate-100 transition"
                    >
                        Add to Cart
                    </button>
                @endif
            </div>
        </div>
    </div>
@endif
