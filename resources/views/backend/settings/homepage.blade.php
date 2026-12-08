@extends('layouts.backend.app')

@section('title', 'Homepage Settings')

@section('content')
@php
    $adminEmail = Auth::guard('admin')->user()->email;
    $tab = request('tab', 'hero_banners');
    $heroImages = $settings['hero_banners'] ?? [];
    $maxHeroImages = 20;
@endphp

<div class="dash-topbar d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Homepage &amp; Dynamic Hero Settings</h4>
        <p class="text-muted small mb-0">Upload unlimited Hero product images (scroll-interactive showcase) and customize all Hero headings &amp; buttons.</p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="{{ route('home') }}" target="_blank" class="dash-action-link">
            <i class="bi bi-box-arrow-up-right"></i> Preview Home
        </a>
        <div class="dropdown ms-1">
            <a href="#" class="user-chip dropdown-toggle" data-bs-toggle="dropdown">
                <img src="https://placehold.co/32x32/0f172a/fff?text={{ strtoupper(substr($adminEmail, 0, 1)) }}" class="rounded-circle" alt="Admin">
                <span>
                    <span class="name d-block">{{ $adminEmail }}</span>
                    <span class="role">Administrator</span>
                </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('home') }}"><i class="bi bi-globe me-2"></i>Visit Site</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger mb-4">
        <ul class="mb-0 ps-3 small">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    {{-- Left Navigation Tabs --}}
    <div class="col-lg-3">
        <div class="stat-card p-0 overflow-hidden">
            <div class="list-group list-group-flush">
                <a href="{{ route('admin.settings.homepage', ['tab' => 'hero_banners']) }}"
                   class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-3 px-3 {{ $tab === 'hero_banners' ? 'active' : '' }}">
                    <span class="small fw-semibold"><i class="bi bi-images me-2"></i>Hero Product Images</span>
                    <span class="badge {{ $tab === 'hero_banners' ? 'bg-white text-dark' : 'bg-primary-subtle text-primary' }}">{{ count($heroImages) }}</span>
                </a>
                <a href="{{ route('admin.settings.homepage', ['tab' => 'hero_config']) }}"
                   class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-3 px-3 {{ $tab === 'hero_config' ? 'active' : '' }}">
                    <span class="small fw-semibold"><i class="bi bi-type-h1 me-2"></i>Hero Text &amp; Buttons</span>
                </a>
                <a href="{{ route('admin.settings.homepage', ['tab' => 'drop_config']) }}"
                   class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-3 px-3 {{ $tab === 'drop_config' ? 'active' : '' }}">
                    <span class="small fw-semibold"><i class="bi bi-lightning-charge me-2"></i>New Arrival &amp; Drop</span>
                </a>
                <a href="{{ route('admin.settings.homepage', ['tab' => 'home_sections_config']) }}"
                   class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-3 px-3 {{ $tab === 'home_sections_config' ? 'active' : '' }}">
                    <span class="small fw-semibold"><i class="bi bi-layout-text-window me-2"></i>Sections &amp; Philosophy</span>
                </a>
                <a href="{{ route('admin.upcoming-products.index') }}"
                   class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-3 px-3 text-danger">
                    <span class="small fw-semibold"><i class="bi bi-stars me-2"></i>Upcoming Products</span>
                    <i class="bi bi-arrow-right-short"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- Right Content --}}
    <div class="col-lg-9">
        @if($tab === 'hero_config')
            <div class="stat-card">
                <h5 class="fw-bold text-dark mb-1"><i class="bi bi-type-h1 me-2 text-primary"></i>Dynamic Hero Text &amp; CTA Buttons</h5>
                <p class="text-muted small mb-4">Customize all text, badges, buttons, and trust highlights displayed on the homepage Hero Section.</p>

                <form method="POST" action="{{ route('admin.settings.homepage.update', 'hero_config') }}">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Top Pill Badge</label>
                            <input type="text" name="badge_text" class="form-control" value="{{ old('badge_text', $heroConfig['badge_text']) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Headline Line 1 (White)</label>
                            <input type="text" name="title_line_1" class="form-control" value="{{ old('title_line_1', $heroConfig['title_line_1']) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Headline Line 2 (Crimson Red)</label>
                            <input type="text" name="title_line_2" class="form-control" value="{{ old('title_line_2', $heroConfig['title_line_2']) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Subtitle Description</label>
                        <textarea name="subtitle" rows="3" class="form-control" required>{{ old('subtitle', $heroConfig['subtitle']) }}</textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Primary Button Text</label>
                            <input type="text" name="primary_btn_text" class="form-control" value="{{ old('primary_btn_text', $heroConfig['primary_btn_text']) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Primary Button Link</label>
                            <input type="text" name="primary_btn_url" class="form-control" value="{{ old('primary_btn_url', $heroConfig['primary_btn_url']) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Secondary Button Text</label>
                            <input type="text" name="secondary_btn_text" class="form-control" value="{{ old('secondary_btn_text', $heroConfig['secondary_btn_text']) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Secondary Button Link</label>
                            <input type="text" name="secondary_btn_url" class="form-control" value="{{ old('secondary_btn_url', $heroConfig['secondary_btn_url']) }}">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Top-Right Floating Tag (e.g. Featured Drop)</label>
                            <input type="text" name="featured_tag" class="form-control" value="{{ old('featured_tag', $heroConfig['featured_tag']) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Bottom-Right Spec Tag (e.g. 400 GSM Heavyweight)</label>
                            <input type="text" name="spec_tag" class="form-control" value="{{ old('spec_tag', $heroConfig['spec_tag']) }}">
                        </div>
                    </div>

                    <div class="border-top pt-3 mb-4">
                        <label class="form-label fw-bold text-dark d-block mb-3">Hero Trust Highlights (3 Items)</label>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <input type="text" name="trust_1_title" class="form-control mb-2" value="{{ old('trust_1_title', $heroConfig['trust_1_title']) }}" placeholder="e.g. 100%">
                                <input type="text" name="trust_1_sub" class="form-control form-control-sm" value="{{ old('trust_1_sub', $heroConfig['trust_1_sub']) }}" placeholder="e.g. Premium Quality">
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="trust_2_title" class="form-control mb-2" value="{{ old('trust_2_title', $heroConfig['trust_2_title']) }}" placeholder="e.g. Fast">
                                <input type="text" name="trust_2_sub" class="form-control form-control-sm" value="{{ old('trust_2_sub', $heroConfig['trust_2_sub']) }}" placeholder="e.g. Nationwide Delivery">
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="trust_3_title" class="form-control mb-2" value="{{ old('trust_3_title', $heroConfig['trust_3_title']) }}" placeholder="e.g. Easy">
                                <input type="text" name="trust_3_sub" class="form-control form-control-sm" value="{{ old('trust_3_sub', $heroConfig['trust_3_sub']) }}" placeholder="e.g. Returns">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save"></i> Save Hero Content
                        </button>
                    </div>
                </form>
            </div>
        @elseif($tab === 'drop_config')
            <div class="stat-card">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h5 class="fw-bold text-dark mb-1"><i class="bi bi-lightning-charge me-2 text-danger"></i>New Arrival &amp; Exclusive (Drop Showcase)</h5>
                        <p class="text-muted small mb-0">Customize the Drop #02 showcase text, featured model image, CTA button, and Upcoming Releases heading.</p>
                    </div>
                    <a href="{{ route('admin.upcoming-products.index') }}" class="btn btn-sm btn-outline-dark">
                        <i class="bi bi-stars me-1"></i> Bind Upcoming Products
                    </a>
                </div>

                <form method="POST" action="{{ route('admin.settings.homepage.update', 'drop_config') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Kicker Label</label>
                            <input type="text" name="kicker" class="form-control" value="{{ old('kicker', $dropConfig['kicker']) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Title Line 1</label>
                            <input type="text" name="title_line_1" class="form-control" value="{{ old('title_line_1', $dropConfig['title_line_1']) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Title Line 2</label>
                            <input type="text" name="title_line_2" class="form-control" value="{{ old('title_line_2', $dropConfig['title_line_2']) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="2" class="form-control" required>{{ old('description', $dropConfig['description']) }}</textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Button Text</label>
                            <input type="text" name="btn_text" class="form-control" value="{{ old('btn_text', $dropConfig['btn_text']) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Button Link</label>
                            <input type="text" name="btn_url" class="form-control" value="{{ old('btn_url', $dropConfig['btn_url']) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Upcoming Carousel Heading</label>
                            <input type="text" name="upcoming_heading" class="form-control" value="{{ old('upcoming_heading', $dropConfig['upcoming_heading']) }}" required>
                        </div>
                    </div>

                    <div class="border-top pt-3 mb-4">
                        <label class="form-label fw-semibold">Center Featured Drop Image</label>
                        <div class="d-flex flex-wrap align-items-center gap-3">
                            <img
                                src="{{ !empty($dropConfig['featured_image']) ? asset('storage/' . $dropConfig['featured_image']) : asset('frontend/images/hodie-1.jpeg') }}"
                                alt="Drop Showcase Preview"
                                class="rounded-3 border object-fit-cover"
                                style="width: 96px; height: 118px; background: #111;"
                            >
                            <div class="flex-grow-1">
                                <input type="file" name="featured_image" class="form-control mb-2" accept="image/*">
                                @if(!empty($dropConfig['featured_image']))
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remove_featured_image" value="1" id="removeDropImg">
                                        <label class="form-check-label small text-muted" for="removeDropImg">Reset to default drop image</label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save"></i> Save Drop Showcase
                        </button>
                    </div>
                </form>
            </div>
        @elseif($tab === 'home_sections_config')
            <div class="stat-card">
                <h5 class="fw-bold text-dark mb-1"><i class="bi bi-layout-text-window me-2 text-primary"></i>Homepage Sections &amp; Brand Philosophy</h5>
                <p class="text-muted small mb-4">Customize headings, subtitles, CTA labels, and the Our Philosophy collage images.</p>

                <form method="POST" action="{{ route('admin.settings.homepage.update', 'home_sections_config') }}" enctype="multipart/form-data">
                    @csrf

                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Shop By Category &amp; Trending Menswear</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Category Eyebrow</label>
                            <input type="text" name="cat_eyebrow" class="form-control" value="{{ old('cat_eyebrow', $homeSections['cat_eyebrow']) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Category Title</label>
                            <input type="text" name="cat_title" class="form-control" value="{{ old('cat_title', $homeSections['cat_title']) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Category Button Text</label>
                            <input type="text" name="cat_btn_text" class="form-control" value="{{ old('cat_btn_text', $homeSections['cat_btn_text']) }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category Subtitle</label>
                        <input type="text" name="cat_subtitle" class="form-control" value="{{ old('cat_subtitle', $homeSections['cat_subtitle']) }}" required>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Trending Section Title</label>
                            <input type="text" name="trending_title" class="form-control" value="{{ old('trending_title', $homeSections['trending_title']) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">All Tab Label</label>
                            <input type="text" name="trending_all_label" class="form-control" value="{{ old('trending_all_label', $homeSections['trending_all_label']) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Trending Bottom Button</label>
                            <input type="text" name="trending_btn_text" class="form-control" value="{{ old('trending_btn_text', $homeSections['trending_btn_text']) }}" required>
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Our Philosophy (Story Section)</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Philosophy Kicker</label>
                            <input type="text" name="story_kicker" class="form-control" value="{{ old('story_kicker', $homeSections['story_kicker']) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Headline Line 1</label>
                            <input type="text" name="story_title_1" class="form-control" value="{{ old('story_title_1', $homeSections['story_title_1']) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Headline Line 2</label>
                            <input type="text" name="story_title_2" class="form-control" value="{{ old('story_title_2', $homeSections['story_title_2']) }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Philosophy Description</label>
                        <textarea name="story_description" rows="2" class="form-control" required>{{ old('story_description', $homeSections['story_description']) }}</textarea>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Story Button Text</label>
                            <input type="text" name="story_btn_text" class="form-control" value="{{ old('story_btn_text', $homeSections['story_btn_text']) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Story Button Link</label>
                            <input type="text" name="story_btn_url" class="form-control" value="{{ old('story_btn_url', $homeSections['story_btn_url']) }}" required>
                        </div>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Collage Main Image</label>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ !empty($homeSections['story_image_1']) ? asset('storage/' . $homeSections['story_image_1']) : asset('frontend/images/promo-model.jpg') }}" alt="Story 1" class="rounded border object-fit-cover" style="width: 64px; height: 64px;">
                                <input type="file" name="story_image_1" class="form-control form-control-sm" accept="image/*">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Collage Secondary Image</label>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ !empty($homeSections['story_image_2']) ? asset('storage/' . $homeSections['story_image_2']) : asset('frontend/images/hodie-1.jpeg') }}" alt="Story 2" class="rounded border object-fit-cover" style="width: 64px; height: 64px;">
                                <input type="file" name="story_image_2" class="form-control form-control-sm" accept="image/*">
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-3">Customer Reviews Section</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Reviews Heading</label>
                            <input type="text" name="reviews_title" class="form-control" value="{{ old('reviews_title', $homeSections['reviews_title']) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Reviews Subtitle</label>
                            <input type="text" name="reviews_subtitle" class="form-control" value="{{ old('reviews_subtitle', $homeSections['reviews_subtitle']) }}" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save"></i> Save Sections &amp; Philosophy
                        </button>
                    </div>
                </form>
            </div>
        @else
            <div class="stat-card">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div>
                        <h5 class="fw-bold text-dark mb-1"><i class="bi bi-images me-2 text-primary"></i>Dynamic Hero Scroll Showcase Images</h5>
                        <p class="text-muted small mb-0">
                            Upload up to <strong>{{ $maxHeroImages }}</strong> product images (JPG, PNG, WebP). Background is automatically removed or blended to match the dark crimson Hero stage, and visitors scroll step-by-step through every uploaded image.
                        </p>
                    </div>
                    <span class="badge bg-dark px-3 py-2">{{ count($heroImages) }} / {{ $maxHeroImages }} Images</span>
                </div>

                {{-- Current Hero Showcase Images --}}
                @if(count($heroImages) > 0)
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Current Showcase Order (01 shows first, next scrolls into 02, 03...)</label>
                        <div class="row g-3">
                            @foreach($heroImages as $imgIdx => $img)
                                <div class="col-6 col-sm-4 col-md-3">
                                    <div class="border rounded-3 overflow-hidden bg-dark position-relative">
                                        <span class="badge bg-danger position-absolute top-0 start-0 m-2" style="z-index:2;">
                                            {{ str_pad((string) ($imgIdx + 1), 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <div class="p-2 d-flex align-items-center justify-content-center" style="height: 165px; background: #050505 url('{{ asset('frontend/images/hero-stage.jpg') }}') center/cover no-repeat;">
                                            <img src="{{ asset('storage/' . $img) }}" alt="Hero Product {{ $imgIdx + 1 }}" style="width: 78%; height: 78%; object-fit: contain; margin-top: -10px; filter: drop-shadow(0 14px 18px rgba(0,0,0,0.92)) drop-shadow(0 0 14px rgba(237,27,36,0.35));">
                                        </div>
                                        <div class="p-2 bg-white border-top d-flex align-items-center justify-content-between gap-1">
                                            <div class="d-flex gap-1">
                                                @if($imgIdx > 0)
                                                    <form method="POST" action="{{ route('admin.settings.homepage.update', 'hero_banners') }}" class="d-inline">
                                                        @csrf
                                                        <button type="submit" name="move_left" value="{{ $imgIdx }}" class="btn btn-sm btn-light border px-2 py-0" title="Move Earlier">
                                                            <i class="bi bi-arrow-left"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                                @if($imgIdx < count($heroImages) - 1)
                                                    <form method="POST" action="{{ route('admin.settings.homepage.update', 'hero_banners') }}" class="d-inline">
                                                        @csrf
                                                        <button type="submit" name="move_right" value="{{ $imgIdx }}" class="btn btn-sm btn-light border px-2 py-0" title="Move Later">
                                                            <i class="bi bi-arrow-right"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                            <form method="POST" action="{{ route('admin.settings.homepage.update', 'hero_banners') }}" class="d-inline" onsubmit="return confirm('Remove this hero image?')">
                                                @csrf
                                                <button type="submit" name="delete_images[]" value="{{ $img }}" class="btn btn-sm btn-outline-danger px-2 py-0" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="alert alert-info small mb-4">
                        <i class="bi bi-info-circle me-1"></i>
                        No custom hero images uploaded yet — currently showing the 2 built-in default hoodies. Upload any product image (JPG, PNG, WebP) below — its background will be automatically adapted and fitted to the Hero section!
                    </div>
                @endif

                {{-- Multi-Upload Form with Automatic Background Removal & Hero Fit --}}
                @if(count($heroImages) < $maxHeroImages)
                    <form method="POST" action="{{ route('admin.settings.homepage.update', 'hero_banners') }}" enctype="multipart/form-data" class="border-top pt-4" id="heroUploadForm">
                        @csrf
                        <div class="mb-3">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <label class="form-label fw-semibold mb-0">
                                    Upload Hero Product Images
                                    <span class="text-muted fw-normal small">({{ $maxHeroImages - count($heroImages) }} slots remaining)</span>
                                </label>
                                <div class="d-flex align-items-center gap-2">
                                    <label for="heroBgModeSelect" class="small fw-bold text-dark mb-0 text-nowrap">
                                        <i class="bi bi-magic text-danger me-1"></i>Hero Fit Mode:
                                    </label>
                                    <select id="heroBgModeSelect" class="form-select form-select-sm" style="width: auto; min-width: 215px;">
                                        <option value="auto" selected>Auto (Remove BG / Stage Blend)</option>
                                        <option value="cutout">Force Transparent Cutout</option>
                                        <option value="vignette">Soft Hero Stage Vignette</option>
                                        <option value="original">Keep Original Image</option>
                                    </select>
                                </div>
                            </div>

                            <input type="file" name="images[]" id="heroImagesInput" class="form-control" accept="image/*" multiple required>

                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-2 p-2 px-3 rounded-3 bg-light border" id="bgSensitivityBar">
                                <div class="small text-muted">
                                    <i class="bi bi-sparkles text-danger me-1"></i>
                                    যেকোনো JPG/PNG/WebP ইমেজ আপলোড করলে অটোমেটিক ব্যাকগ্রাউন্ড অ্যাডজাস্ট ও ক্রপ হয়ে হিরো স্টেজে ফিট হবে।
                                </div>
                                <div class="d-flex align-items-center gap-2" style="min-width: 220px;">
                                    <label for="bgToleranceSlider" class="small fw-semibold text-dark mb-0 text-nowrap">Cutoff:</label>
                                    <input type="range" id="bgToleranceSlider" class="form-range mb-0" min="16" max="75" value="38">
                                    <span id="bgToleranceVal" class="badge bg-dark">38</span>
                                </div>
                            </div>
                        </div>

                        {{-- Live Processed Preview Over Dark Crimson Hero Stage --}}
                        <div id="heroProcessedPreviewWrap" class="mb-3" style="display:none;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="small fw-bold text-dark"><i class="bi bi-eye text-danger me-1"></i>Live Hero Cutout Preview</span>
                                <span id="heroProcessStatus" class="badge bg-success-subtle text-success">Ready</span>
                            </div>
                            <div id="heroProcessedPreviewGrid" class="row g-3"></div>
                        </div>

                        <button type="submit" id="heroUploadSubmitBtn" class="btn btn-primary">
                            <i class="bi bi-cloud-arrow-up"></i> Upload Hero Images
                        </button>
                    </form>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const uploadForm = document.getElementById('heroUploadForm');
    const fileInput = document.getElementById('heroImagesInput');
    const modeSelect = document.getElementById('heroBgModeSelect');
    const toleranceSlider = document.getElementById('bgToleranceSlider');
    const toleranceVal = document.getElementById('bgToleranceVal');
    const sensitivityBar = document.getElementById('bgSensitivityBar');
    const previewWrap = document.getElementById('heroProcessedPreviewWrap');
    const previewGrid = document.getElementById('heroProcessedPreviewGrid');
    const statusBadge = document.getElementById('heroProcessStatus');
    const submitBtn = document.getElementById('heroUploadSubmitBtn');
    const heroStageBgUrl = @json(asset('frontend/images/hero-stage.jpg'));

    if (!fileInput) return;

    let rawOriginalFiles = [];
    let isProcessing = false;
    let runCounter = 0;

    function colorDist(r1, g1, b1, r2, g2, b2) {
        const dr = r1 - r2;
        const dg = g1 - g2;
        const db = b1 - b2;
        return Math.sqrt(dr * dr + dg * dg + db * db);
    }

    function applyVignetteBlend(img, maxDim) {
        let w = img.naturalWidth || img.width;
        let h = img.naturalHeight || img.height;
        const side = Math.min(maxDim, Math.max(480, Math.min(w, h)));
        const outW = Math.round(side * 0.92);
        const outH = side;

        const canvas = document.createElement('canvas');
        canvas.width = outW;
        canvas.height = outH;
        const ctx = canvas.getContext('2d');

        // Cover-fit subject cleanly centered inside portrait hero frame
        const scale = Math.max(outW / w, outH / h);
        const drawW = w * scale;
        const drawH = h * scale;
        const dx = (outW - drawW) / 2;
        const dy = (outH - drawH) / 2;
        ctx.drawImage(img, dx, dy, drawW, drawH);

        // Soft crimson-black edge harmonization
        const tint = ctx.createRadialGradient(
            outW * 0.5, outH * 0.48, outW * 0.25,
            outW * 0.5, outH * 0.5, outH * 0.54
        );
        tint.addColorStop(0, 'rgba(0,0,0,0)');
        tint.addColorStop(0.75, 'rgba(20,4,6,0.22)');
        tint.addColorStop(1, 'rgba(8,2,3,0.72)');
        ctx.fillStyle = tint;
        ctx.fillRect(0, 0, outW, outH);

        // Smooth feathered elliptical alpha mask so all 4 edges melt into the crimson neon stage
        ctx.globalCompositeOperation = 'destination-in';
        const mask = ctx.createRadialGradient(
            outW * 0.5, outH * 0.48, Math.min(outW, outH) * 0.28,
            outW * 0.5, outH * 0.49, Math.min(outW, outH) * 0.50
        );
        mask.addColorStop(0, 'rgba(0,0,0,1)');
        mask.addColorStop(0.68, 'rgba(0,0,0,0.96)');
        mask.addColorStop(0.88, 'rgba(0,0,0,0.45)');
        mask.addColorStop(1, 'rgba(0,0,0,0)');
        ctx.fillStyle = mask;
        ctx.fillRect(0, 0, outW, outH);
        ctx.globalCompositeOperation = 'source-over';

        return canvas;
    }

    function runSafeFloodFill(d, w, h, tolerance) {
        const buckets = new Map();
        const samplePoint = (x, y, weight) => {
            const off = (y * w + x) * 4;
            if (d[off + 3] < 25) return;
            const qr = Math.round(d[off] / 12) * 12;
            const qg = Math.round(d[off + 1] / 12) * 12;
            const qb = Math.round(d[off + 2] / 12) * 12;
            const key = `${qr},${qg},${qb}`;
            const entry = buckets.get(key) || { r: 0, g: 0, b: 0, count: 0 };
            entry.r += d[off] * weight;
            entry.g += d[off + 1] * weight;
            entry.b += d[off + 2] * weight;
            entry.count += weight;
            buckets.set(key, entry);
        };

        // Strongly weight the 4 outer corners (avoids mistaking a garment hem touching bottom edge as background!)
        const cornerPatch = Math.max(4, Math.min(12, Math.floor(Math.min(w, h) * 0.02)));
        for (let dy = 0; dy < cornerPatch; dy++) {
            for (let dx = 0; dx < cornerPatch; dx++) {
                samplePoint(dx, dy, 4);
                samplePoint(w - 1 - dx, dy, 4);
                samplePoint(dx, h - 1 - dy, 2);
                samplePoint(w - 1 - dx, h - 1 - dy, 2);
            }
        }

        // Sample full perimeter
        const stepX = Math.max(1, Math.floor(w / 110));
        const stepY = Math.max(1, Math.floor(h / 110));
        for (let x = 0; x < w; x += stepX) {
            samplePoint(x, 0, 2);
            samplePoint(x, Math.min(h - 1, 2), 1);
            samplePoint(x, h - 1, 1);
        }
        for (let y = 0; y < h; y += stepY) {
            samplePoint(0, y, 2);
            samplePoint(Math.min(w - 1, 2), y, 1);
            samplePoint(w - 1, y, 2);
            samplePoint(Math.max(0, w - 3), y, 1);
        }

        const sortedBuckets = Array.from(buckets.values())
            .sort((a, b) => b.count - a.count)
            .map((e) => ({
                r: e.r / e.count,
                g: e.g / e.count,
                b: e.b / e.count,
                count: e.count,
            }));

        const bgSeeds = [];
        if (sortedBuckets.length > 0) {
            const primary = sortedBuckets[0];
            bgSeeds.push(primary);

            const pMax = Math.max(primary.r, primary.g, primary.b);
            const pMin = Math.min(primary.r, primary.g, primary.b);
            const pLum = (primary.r * 299 + primary.g * 587 + primary.b * 114) / 1000;
            const primaryLightNeutral = (pMax - pMin) <= 22 && pLum >= 165;

            for (let i = 1; i < sortedBuckets.length && bgSeeds.length < 3; i++) {
                const cand = sortedBuckets[i];
                const dist = colorDist(cand.r, cand.g, cand.b, primary.r, primary.g, primary.b);
                const cMax = Math.max(cand.r, cand.g, cand.b);
                const cMin = Math.min(cand.r, cand.g, cand.b);
                const cLum = (cand.r * 299 + cand.g * 587 + cand.b * 114) / 1000;
                const candLightNeutral = (cMax - cMin) <= 22 && cLum >= 165;

                // Accept subtle studio gradients/shadows OR 2-tone light gray/white checkerboards,
                // but NEVER accept a dark garment touching an edge!
                if (dist <= 72 || (primaryLightNeutral && candLightNeutral && cand.count >= primary.count * 0.22)) {
                    bgSeeds.push(cand);
                }
            }
        }

        const bgIsLightNeutral = bgSeeds.length > 0 && bgSeeds.every((c) => {
            const max = Math.max(c.r, c.g, c.b);
            const min = Math.min(c.r, c.g, c.b);
            const lum = (c.r * 299 + c.g * 587 + c.b * 114) / 1000;
            return (max - min) <= 26 && lum >= 160;
        });

        const lightLumCutoff = Math.max(135, 218 - tolerance * 1.15);

        const matchesBg = (x, y) => {
            const off = (y * w + x) * 4;
            if (d[off + 3] < 25) return true;
            const r = d[off], g = d[off + 1], b = d[off + 2];

            for (let s = 0; s < bgSeeds.length; s++) {
                if (colorDist(r, g, b, bgSeeds[s].r, bgSeeds[s].g, bgSeeds[s].b) <= tolerance) {
                    return true;
                }
            }

            if (bgIsLightNeutral) {
                const max = Math.max(r, g, b);
                const min = Math.min(r, g, b);
                const lum = (r * 299 + g * 587 + b * 114) / 1000;
                if ((max - min) <= 22 && lum >= lightLumCutoff) {
                    return true;
                }
            }
            return false;
        };

        const isBg = new Uint8Array(w * h);
        const queue = new Int32Array(w * h);
        let head = 0, tail = 0;

        const pushSeed = (x, y) => {
            const idx = y * w + x;
            if (!isBg[idx] && matchesBg(x, y)) {
                isBg[idx] = 1;
                queue[tail++] = idx;
            }
        };

        for (let x = 0; x < w; x++) {
            pushSeed(x, 0);
            pushSeed(x, h - 1);
        }
        for (let y = 0; y < h; y++) {
            pushSeed(0, y);
            pushSeed(w - 1, y);
        }

        while (head < tail) {
            const cur = queue[head++];
            const cx = cur % w;
            const cy = (cur - cx) / w;

            if (cx > 0) {
                const n = cur - 1;
                if (!isBg[n] && matchesBg(cx - 1, cy)) { isBg[n] = 1; queue[tail++] = n; }
            }
            if (cx < w - 1) {
                const n = cur + 1;
                if (!isBg[n] && matchesBg(cx + 1, cy)) { isBg[n] = 1; queue[tail++] = n; }
            }
            if (cy > 0) {
                const n = cur - w;
                if (!isBg[n] && matchesBg(cx, cy - 1)) { isBg[n] = 1; queue[tail++] = n; }
            }
            if (cy < h - 1) {
                const n = cur + w;
                if (!isBg[n] && matchesBg(cx, cy + 1)) { isBg[n] = 1; queue[tail++] = n; }
            }
        }

        return { isBg, bgSeeds, bgIsLightNeutral, removedCount: tail };
    }

    function normalizeCropCanvas(sourceCanvas, d, w, h) {
        let minX = w, minY = h, maxX = 0, maxY = 0;
        let fgCount = 0;
        for (let y = 0; y < h; y++) {
            for (let x = 0; x < w; x++) {
                const off = (y * w + x) * 4;
                if (d[off + 3] > 20) {
                    fgCount++;
                    if (x < minX) minX = x;
                    if (x > maxX) maxX = x;
                    if (y < minY) minY = y;
                    if (y > maxY) maxY = y;
                }
            }
        }

        if (fgCount < 50 || maxX <= minX || maxY <= minY) {
            return sourceCanvas;
        }

        const pad = 12;
        minX = Math.max(0, minX - pad);
        minY = Math.max(0, minY - pad);
        maxX = Math.min(w - 1, maxX + pad);
        maxY = Math.min(h - 1, maxY + pad);
        const cw = maxX - minX + 1;
        const ch = maxY - minY + 1;

        // Normalize very small cutouts up to crisp retina resolution (min 640px longest side, max 960px)
        const targetMax = 940;
        const targetMin = 680;
        const longest = Math.max(cw, ch);
        let scale = 1;
        if (longest > targetMax) scale = targetMax / longest;
        else if (longest < targetMin) scale = targetMin / longest;

        const outW = Math.max(1, Math.round(cw * scale));
        const outH = Math.max(1, Math.round(ch * scale));

        const finalCanvas = document.createElement('canvas');
        finalCanvas.width = outW;
        finalCanvas.height = outH;
        const fctx = finalCanvas.getContext('2d');
        fctx.imageSmoothingEnabled = true;
        fctx.imageSmoothingQuality = 'high';
        fctx.drawImage(sourceCanvas, minX, minY, cw, ch, 0, 0, outW, outH);

        return finalCanvas;
    }

    function processImageFile(file, mode, tolerance) {
        return new Promise((resolve) => {
            const img = new Image();
            const objUrl = URL.createObjectURL(file);

            img.onload = function () {
                URL.revokeObjectURL(objUrl);

                const maxDim = 960;
                let w = img.naturalWidth || img.width;
                let h = img.naturalHeight || img.height;
                if (w > maxDim || h > maxDim) {
                    const ratio = Math.min(maxDim / w, maxDim / h);
                    w = Math.max(1, Math.round(w * ratio));
                    h = Math.max(1, Math.round(h * ratio));
                }

                if (mode === 'original') {
                    const origCanvas = document.createElement('canvas');
                    origCanvas.width = w;
                    origCanvas.height = h;
                    origCanvas.getContext('2d').drawImage(img, 0, 0, w, h);
                    resolve({ file, previewUrl: origCanvas.toDataURL('image/png'), modeLabel: 'Original' });
                    return;
                }

                if (mode === 'vignette') {
                    const vCanvas = applyVignetteBlend(img, maxDim);
                    vCanvas.toBlob((blob) => {
                        const baseName = file.name.replace(/\.[^.]+$/, '') || 'hero-product';
                        const outFile = new File([blob || file], baseName + '-hero-blend.png', { type: 'image/png' });
                        resolve({ file: outFile, previewUrl: vCanvas.toDataURL('image/png'), modeLabel: 'Stage Blend' });
                    }, 'image/png');
                    return;
                }

                const canvas = document.createElement('canvas');
                canvas.width = w;
                canvas.height = h;
                const ctx = canvas.getContext('2d', { willReadFrequently: true });
                ctx.drawImage(img, 0, 0, w, h);

                const imgData = ctx.getImageData(0, 0, w, h);
                const d = imgData.data;
                const totalPixels = w * h;

                // Check if image already has real transparent corners
                const cornerIdx = [
                    0,
                    (w - 1) * 4,
                    ((h - 1) * w) * 4,
                    ((h - 1) * w + (w - 1)) * 4,
                ];
                let transparentCorners = 0;
                cornerIdx.forEach((off) => {
                    if (d[off + 3] < 25) transparentCorners++;
                });

                let modeLabel = 'Auto Cutout';

                if (transparentCorners >= 3) {
                    // Already transparent PNG/WebP — preserve existing alpha & auto-crop to hero proportions
                    modeLabel = 'Transparent Crop';
                    const finalCanvas = normalizeCropCanvas(canvas, d, w, h);
                    finalCanvas.toBlob((blob) => {
                        const baseName = file.name.replace(/\.[^.]+$/, '') || 'hero-product';
                        const outFile = new File([blob || file], baseName + '-hero.png', { type: 'image/png' });
                        resolve({ file: outFile, previewUrl: finalCanvas.toDataURL('image/png'), modeLabel });
                    }, 'image/png');
                    return;
                }

                // Run safe exterior flood-fill background removal
                let flood = runSafeFloodFill(d, w, h, tolerance);
                let fgRatio = 1 - (flood.removedCount / totalPixels);

                // Safety guard: if subject was over-erased (e.g. white shirt on white bg), auto-tighten tolerance
                if (fgRatio < 0.05) {
                    const tighter = Math.max(12, Math.round(tolerance * 0.45));
                    flood = runSafeFloodFill(d, w, h, tighter);
                    fgRatio = 1 - (flood.removedCount / totalPixels);
                }

                const bgRemovedRatio = flood.removedCount / totalPixels;

                // Auto Smart Fallback: if full-scene/lifestyle photo has no removable solid backdrop (< 8% removed),
                // smoothly blend it into the dark crimson Hero stage via feathered vignette!
                if (mode === 'auto' && (bgRemovedRatio < 0.08 || fgRatio < 0.04)) {
                    const vCanvas = applyVignetteBlend(img, maxDim);
                    vCanvas.toBlob((blob) => {
                        const baseName = file.name.replace(/\.[^.]+$/, '') || 'hero-product';
                        const outFile = new File([blob || file], baseName + '-hero-blend.png', { type: 'image/png' });
                        resolve({ file: outFile, previewUrl: vCanvas.toDataURL('image/png'), modeLabel: 'Auto Stage Blend' });
                    }, 'image/png');
                    return;
                }

                const { isBg, bgSeeds, bgIsLightNeutral } = flood;

                // 2-pass anti-aliased fringe cleanup + dark-stage edge defringe (eliminates white halo!)
                const softEdge = new Uint8Array(totalPixels);
                for (let pass = 0; pass < 2; pass++) {
                    const toClear = [];
                    for (let y = 1; y < h - 1; y++) {
                        for (let x = 1; x < w - 1; x++) {
                            const idx = y * w + x;
                            if (isBg[idx]) continue;
                            if (isBg[idx - 1] || isBg[idx + 1] || isBg[idx - w] || isBg[idx + w]) {
                                const off = idx * 4;
                                const r = d[off], g = d[off + 1], b = d[off + 2];
                                let minDist = 999;
                                for (let s = 0; s < bgSeeds.length; s++) {
                                    const dist = colorDist(r, g, b, bgSeeds[s].r, bgSeeds[s].g, bgSeeds[s].b);
                                    if (dist < minDist) minDist = dist;
                                }
                                if (minDist <= tolerance * 1.45) {
                                    toClear.push(idx);
                                } else if (pass === 1 && minDist <= tolerance * 2.15) {
                                    softEdge[idx] = 1;
                                }
                            }
                        }
                    }
                    for (let i = 0; i < toClear.length; i++) isBg[toClear[i]] = 1;
                }

                for (let i = 0; i < totalPixels; i++) {
                    const off = i * 4;
                    if (isBg[i]) {
                        d[off + 3] = 0;
                    } else if (softEdge[i]) {
                        d[off + 3] = Math.round(d[off + 3] * 0.52);
                        // Decontaminate light/white halo pixels so edges melt cleanly into dark crimson stage
                        if (bgIsLightNeutral) {
                            d[off] = Math.round(d[off] * 0.78);
                            d[off + 1] = Math.round(d[off + 1] * 0.72);
                            d[off + 2] = Math.round(d[off + 2] * 0.74);
                        }
                    }
                }

                ctx.putImageData(imgData, 0, 0);
                const finalCanvas = normalizeCropCanvas(canvas, d, w, h);

                finalCanvas.toBlob((blob) => {
                    const baseName = file.name.replace(/\.[^.]+$/, '') || 'hero-product';
                    const outFile = new File([blob || file], baseName + '-cutout.png', { type: 'image/png' });
                    resolve({ file: outFile, previewUrl: finalCanvas.toDataURL('image/png'), modeLabel });
                }, 'image/png');
            };

            img.onerror = function () {
                URL.revokeObjectURL(objUrl);
                resolve({ file, previewUrl: null, modeLabel: 'Original' });
            };

            img.src = objUrl;
        });
    }

    async function runProcessingPipeline() {
        if (!rawOriginalFiles.length) {
            previewWrap.style.display = 'none';
            return;
        }

        const currentRun = ++runCounter;
        const mode = modeSelect ? modeSelect.value : 'auto';
        const tolerance = toleranceSlider ? parseInt(toleranceSlider.value, 10) : 38;

        if (sensitivityBar) {
            const usesCutoff = (mode === 'auto' || mode === 'cutout');
            sensitivityBar.style.opacity = usesCutoff ? '1' : '0.45';
            if (toleranceSlider) toleranceSlider.disabled = !usesCutoff;
        }

        isProcessing = true;
        previewWrap.style.display = 'block';
        statusBadge.className = 'badge bg-warning-subtle text-warning';
        statusBadge.textContent = 'Adapting ' + rawOriginalFiles.length + ' image(s) to Hero stage...';
        if (submitBtn) submitBtn.disabled = true;

        const dt = new DataTransfer();
        previewGrid.innerHTML = '';

        for (let i = 0; i < rawOriginalFiles.length; i++) {
            const result = await processImageFile(rawOriginalFiles[i], mode, tolerance);
            if (currentRun !== runCounter) return; // superseded by newer slider change

            dt.items.add(result.file);

            if (result.previewUrl) {
                const col = document.createElement('div');
                col.className = 'col-6 col-sm-4 col-md-3';
                col.innerHTML = `
                    <div class="rounded-3 overflow-hidden border position-relative" style="height:190px; background: #050505 url('${heroStageBgUrl}') center/cover no-repeat;">
                        <span class="badge bg-danger position-absolute top-0 start-0 m-2" style="z-index:2;">New ${String(i + 1).padStart(2, '0')}</span>
                        <span class="badge bg-dark bg-opacity-75 border border-secondary position-absolute bottom-0 end-0 m-2" style="z-index:2; font-size:10px;">${result.modeLabel}</span>
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center p-2">
                            <img src="${result.previewUrl}" alt="Hero Stage Preview" style="width:76%; height:76%; object-fit:contain; margin-top:-12px; filter: drop-shadow(0 16px 20px rgba(0,0,0,0.92)) drop-shadow(0 0 16px rgba(237,27,36,0.36));">
                        </div>
                    </div>
                `;
                previewGrid.appendChild(col);
            }
        }

        if (currentRun !== runCounter) return;

        fileInput.files = dt.files;
        isProcessing = false;
        statusBadge.className = 'badge bg-success-subtle text-success';
        statusBadge.textContent = mode === 'original' ? 'Original Images Ready' : 'Auto Adapted & Fitted to Hero!';
        if (submitBtn) submitBtn.disabled = false;
    }

    fileInput.addEventListener('change', function () {
        rawOriginalFiles = Array.from(this.files || []);
        runProcessingPipeline();
    });

    if (modeSelect) {
        modeSelect.addEventListener('change', runProcessingPipeline);
    }

    if (toleranceSlider && toleranceVal) {
        let debounce = null;
        toleranceSlider.addEventListener('input', function () {
            toleranceVal.textContent = this.value;
            clearTimeout(debounce);
            debounce = setTimeout(runProcessingPipeline, 180);
        });
    }

    if (uploadForm) {
        uploadForm.addEventListener('submit', function (e) {
            if (isProcessing) {
                e.preventDefault();
            }
        });
    }
});
</script>
@endpush
