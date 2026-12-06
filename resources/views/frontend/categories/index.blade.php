@extends('layouts.app')

@section('title', 'Categories')

@section('content')
@php
    $totalCollections = $categories->count();
    $totalPieces = (int) $categories->sum('products_count');
@endphp

<div class="cat-page font-sans">

    <!-- Luxury Dark Editorial Hero -->
    <section class="cat-hero">
        <div class="cat-hero-inner">
            <nav class="cat-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span class="cat-breadcrumb-sep">/</span>
                <span style="color:#ffffff;">Categories</span>
            </nav>

            <div>
                <span class="cat-eyebrow">Curated Menswear</span>
            </div>

            <h1 class="cat-hero-title">Shop By Category</h1>
            <div style="width:64px;height:3px;background:#ED1B24;border-radius:999px;margin:0 auto 16px;"></div>
            <p class="cat-hero-sub">
                Discover signature silhouettes engineered for comfort, precision tailoring, and bold everyday presence.
            </p>

            <div class="cat-hero-stats">
                <span class="cat-stat-item">
                    <span class="cat-stat-dot"></span>
                    <strong>{{ $totalCollections }}</strong> {{ \Illuminate\Support\Str::plural('Collection', $totalCollections) }}
                </span>
                <span class="cat-stat-item">
                    <span class="cat-stat-dot"></span>
                    <strong>{{ $totalPieces }}</strong> Active {{ \Illuminate\Support\Str::plural('Style', $totalPieces) }}
                </span>
                <span class="cat-stat-item">
                    <span class="cat-stat-dot"></span>
                    Nationwide Cash On Delivery
                </span>
            </div>
        </div>
    </section>

    <div class="cat-container">

        <!-- Floating Quick Jump Strip -->
        <div class="cat-toolbar">
            <div class="cat-pills">
                <a href="{{ route('categories.index') }}" class="cat-pill-link is-active">
                    All Categories
                    <span class="cat-pill-count">({{ $totalCollections }})</span>
                </a>
                @foreach($categories as $pillCat)
                    <a href="{{ route('category.products', $pillCat->id) }}" class="cat-pill-link">
                        {{ $pillCat->name }}
                        <span class="cat-pill-count">({{ $pillCat->products_count ?? 0 }})</span>
                    </a>
                @endforeach
            </div>

            <a href="{{ route('shop') }}" class="cat-toolbar-cta">
                <span>View Full Shop</span>
                <span>&rarr;</span>
            </a>
        </div>

        <!-- Editorial Category Grid -->
        <div class="cat-grid">
            @forelse($categories as $category)
                @php
                    $catImage = !empty($category->image)
                        ? (str_starts_with((string) $category->image, 'http') ? $category->image : asset('storage/' . ltrim((string) $category->image, '/')))
                        : asset('frontend/images/hodie-1.jpeg');
                    $count = (int) ($category->products_count ?? 0);
                @endphp
                <a href="{{ route('category.products', $category->id) }}" class="cat-card">
                    <img src="{{ $catImage }}" alt="{{ $category->name }}" class="cat-card-img">
                    <div class="cat-card-overlay"></div>

                    <div class="cat-card-top">
                        <span class="cat-count-badge">
                            {{ $count }} {{ \Illuminate\Support\Str::plural('Piece', $count) }}
                        </span>
                        @if($category->is_trending)
                            <span class="cat-trending-badge">Trending</span>
                        @endif
                    </div>

                    <div class="cat-card-bottom">
                        <h2 class="cat-card-title">{{ $category->name }}</h2>
                        <p class="cat-card-desc">
                            {{ $category->description ?: ('Explore our signature ' . strtolower($category->name) . ' crafted for uncompromising comfort and style.') }}
                        </p>
                        <span class="cat-card-cta">
                            <span>Explore Collection</span>
                            <span>&rarr;</span>
                        </span>
                    </div>
                </a>
            @empty
                <div class="cat-empty">
                    No active categories found yet.
                </div>
            @endforelse
        </div>

        <!-- Bottom Promo CTA Banner -->
        <div class="cat-bottom-banner">
            <div>
                <h2 class="cat-bottom-title">Want to see everything at once?</h2>
                <p class="cat-bottom-sub">Filter all styles by size, color, and price range in our full collection.</p>
            </div>
            <div class="cat-bottom-actions">
                <a href="{{ route('shop') }}" class="cat-btn-red">Browse All Styles</a>
                <a href="{{ route('flash-sale') }}" class="cat-btn-ghost">Flash Sale Offers</a>
            </div>
        </div>

    </div>
</div>
@endsection
