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
        class="mv-dark-prod-card"
    >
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
