@php
    $companySettings = \App\Models\HomepageSetting::get('company_settings', []);
    $siteName = $companySettings['site_name'] ?? 'Marvique';
    $companyPhone = $companySettings['phone'] ?? null;
    $logoUrl = asset('frontend/images/logo-new-marviq-transparent.png');
    $headerCategories = \App\Models\Category::query()
        ->where('is_active', true)
        ->orderBy('name')
        ->take(12)
        ->get(['id', 'name', 'image']);
@endphp

<!-- Top Announcement Strip -->
<div class="sh-announce">
    <div class="sh-announce-inner">
        <div class="sh-announce-side">
            @if(!empty($companyPhone))
                <a href="tel:{{ preg_replace('/\s+/', '', $companyPhone) }}">&#9742; {{ $companyPhone }}</a>
            @endif
        </div>
        <div class="sh-announce-center">
            <span>Cash On Delivery</span>
            <span class="sh-announce-sep"></span>
            <span class="sh-brand-accent">Nationwide Fast Delivery</span>
            <span class="sh-announce-sep sh-hide-xs"></span>
            <span class="sh-hide-xs">Easy Returns</span>
        </div>
        <div class="sh-announce-side is-right">
            <a href="{{ route('contact') }}">Need Help?</a>
        </div>
    </div>
</div>

<!-- Main Header -->
<header class="sh-header" id="site-header">
    <div class="sh-bar">

        <!-- Left: Burger (mobile) + Logo (desktop) -->
        <div class="sh-left">
            <button type="button" data-open-mobile-menu class="sh-icon-btn sh-burger" aria-label="Open menu">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4 7h16M4 12h10M4 17h16"></path>
                </svg>
            </button>

            <a href="{{ route('home') }}" class="sh-logo sh-logo-desktop" aria-label="{{ $siteName }}">
                <img src="{{ $logoUrl }}" alt="{{ $siteName }}">
            </a>
        </div>

        <!-- Center: Mobile Logo + Desktop Full Navigation -->
        <div class="sh-center">
            <a href="{{ route('home') }}" class="sh-logo sh-logo-mobile" aria-label="{{ $siteName }}">
                <img src="{{ $logoUrl }}" alt="{{ $siteName }}">
            </a>

            <nav class="sh-nav" aria-label="Main navigation">
                <a href="{{ route('home') }}" class="sh-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
                <a href="{{ route('shop') }}" class="sh-link {{ request()->routeIs('shop') ? 'is-active' : '' }}">Collection</a>

                <div class="sh-dropdown">
                    <a href="{{ route('categories.index') }}" class="sh-link {{ request()->routeIs('categories.index', 'category.products') ? 'is-active' : '' }}">
                        <span>Categories</span>
                        <svg class="sh-caret" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </a>
                    @if($headerCategories->isNotEmpty())
                        <div class="sh-dropdown-panel">
                            <div class="sh-dropdown-title">Shop by Category</div>
                            <div class="sh-cat-grid">
                                @foreach($headerCategories as $cat)
                                    @php
                                        $catThumb = !empty($cat->image)
                                            ? (str_starts_with((string) $cat->image, 'http') ? $cat->image : asset('storage/' . ltrim((string) $cat->image, '/')))
                                            : asset('frontend/images/hodie-1.jpeg');
                                        $isCatActive = request()->routeIs('category.products') && (int) request()->route('id') === (int) $cat->id;
                                    @endphp
                                    <a href="{{ route('category.products', $cat->id) }}" class="sh-cat-card {{ $isCatActive ? 'is-active' : '' }}">
                                        <img src="{{ $catThumb }}" alt="{{ $cat->name }}" class="sh-cat-thumb">
                                        <span class="sh-cat-name">{{ $cat->name }}</span>
                                    </a>
                                @endforeach
                            </div>
                            <div class="sh-dropdown-footer">
                                <a href="{{ route('categories.index') }}" class="sh-view-all-btn">
                                    View All Categories
                                </a>
                            </div>
                        </div>
                    @endif
                </div>

                <a href="{{ route('flash-sale') }}" class="sh-link is-sale {{ request()->routeIs('flash-sale') ? 'is-active' : '' }}">
                    <span class="sh-sale-dot"></span>
                    <span>Sale</span>
                </a>

                <a href="{{ route('blogs.index') }}" class="sh-link {{ request()->routeIs('blogs.*') ? 'is-active' : '' }}">Blog</a>
                <a href="{{ route('contact') }}" class="sh-link {{ request()->routeIs('contact') ? 'is-active' : '' }}">Contact</a>
            </nav>
        </div>

        <!-- Right: Live Search, Account & Interactive Cart Dropdown -->
        <div class="sh-actions">
            <div class="sh-search is-desktop" data-live-search>
                <div class="sh-search-pill">
                    <input type="text" placeholder="Search products..." autocomplete="off" aria-label="Search products">
                    <button type="button" data-search-trigger class="sh-search-btn" aria-label="Live Search" title="Search">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-5.2-5.2M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"></path>
                        </svg>
                    </button>
                </div>
                <div data-search-results class="sh-search-results hidden"></div>
            </div>

            <button type="button" class="sh-icon-btn sh-search-toggle" id="sh-search-toggle" aria-label="Live Search">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M21 21l-5.2-5.2M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"></path>
                </svg>
            </button>

            @if(auth('admin')->check())
                <a href="{{ route('admin.dashboard') }}" class="sh-account is-admin">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                    <span>Admin</span>
                </a>
            @elseif(auth('web')->check())
                <a href="{{ route('user.dashboard') }}" class="sh-account">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span>Dashboard</span>
                </a>
                <form method="POST" action="{{ route('user.logout') }}" class="d-inline m-0">
                    @csrf
                    <button type="submit" class="sh-icon-btn" title="Logout" aria-label="Logout">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                    </button>
                </form>
            @else
                <a href="{{ route('user.login') }}" class="sh-account">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span>Sign In</span>
                </a>
            @endif

            <!-- Interactive Live Cart Dropdown -->
            <div class="sh-cart-wrap" id="sh-cart-wrap">
                <button
                    type="button"
                    id="sh-cart-toggle"
                    class="sh-icon-btn"
                    aria-label="Shopping Bag"
                    aria-expanded="false"
                    aria-controls="sh-cart-dropdown"
                    title="Shopping Bag"
                >
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M16 10V7a4 4 0 00-8 0v3M5 8h14l1 13H4L5 8z"></path>
                    </svg>
                    <span data-cart-badge class="sh-badge hidden">0</span>
                </button>

                <div id="sh-cart-dropdown" class="sh-cart-dropdown hidden" role="dialog" aria-label="Mini Shopping Cart">
                    <div class="sh-cart-head">
                        <div class="sh-cart-title">
                            Shopping Bag <span id="sh-cart-count-pill" class="sh-cart-count-pill">0</span>
                        </div>
                        <button type="button" id="sh-cart-close" class="sh-cart-close" aria-label="Close Cart">&times;</button>
                    </div>

                    <div id="sh-cart-items" class="sh-cart-items custom-scroll"></div>

                    <div id="sh-cart-footer" class="sh-cart-footer hidden">
                        <div class="sh-cart-subtotal-row">
                            <span>Subtotal</span>
                            <strong id="sh-cart-subtotal">৳0</strong>
                        </div>
                        <div class="sh-cart-btn-row">
                            <a href="{{ route('cart') }}" class="sh-cart-btn-outline">View Cart</a>
                            <a href="{{ route('checkout') }}" class="sh-cart-btn-primary">Checkout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile / Tablet Live Search Row -->
    <div class="sh-mobile-search" id="sh-mobile-search">
        <div data-live-search>
            <div class="sh-search-pill">
                <input type="text" id="sh-mobile-search-input" placeholder="Search products..." autocomplete="off" aria-label="Search products">
                <button type="button" data-search-trigger class="sh-search-btn" aria-label="Live Search">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-5.2-5.2M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"></path>
                    </svg>
                </button>
            </div>
            <div data-search-results class="sh-search-results-mobile hidden"></div>
        </div>
    </div>
</header>

<!-- Mobile Menu Drawer -->
<div id="mobile-menu-drawer" class="sh-drawer hidden">
    <div class="sh-drawer-backdrop" data-close-mobile-menu></div>

    <aside class="sh-drawer-panel">
        <div class="sh-drawer-head">
            <a href="{{ route('home') }}"><img src="{{ $logoUrl }}" alt="{{ $siteName }}"></a>
            <button type="button" data-close-mobile-menu class="sh-icon-btn" aria-label="Close menu">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div class="sh-drawer-body">
            <div class="sh-drawer-label">Menu</div>
            <a href="{{ route('home') }}" class="sh-drawer-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
            <a href="{{ route('shop') }}" class="sh-drawer-link {{ request()->routeIs('shop') ? 'is-active' : '' }}">The Collection</a>

            @php $isMobileCatOpen = request()->routeIs('categories.index', 'category.products'); @endphp
            @if($headerCategories->isNotEmpty())
                <button
                    type="button"
                    id="sh-mobile-cat-toggle"
                    aria-expanded="{{ $isMobileCatOpen ? 'true' : 'false' }}"
                    class="sh-drawer-link sh-drawer-cat-toggle {{ $isMobileCatOpen ? 'is-active' : '' }}"
                >
                    <span>Categories</span>
                    <svg class="sh-drawer-caret" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div id="sh-mobile-cat-panel" class="sh-drawer-cat-panel {{ $isMobileCatOpen ? 'is-open' : '' }}">
                    <div class="sh-cat-grid">
                        @foreach($headerCategories as $cat)
                            @php
                                $catThumb = !empty($cat->image)
                                    ? (str_starts_with((string) $cat->image, 'http') ? $cat->image : asset('storage/' . ltrim((string) $cat->image, '/')))
                                    : asset('frontend/images/hodie-1.jpeg');
                                $isCatActive = request()->routeIs('category.products') && (int) request()->route('id') === (int) $cat->id;
                            @endphp
                            <a href="{{ route('category.products', $cat->id) }}" class="sh-cat-card {{ $isCatActive ? 'is-active' : '' }}">
                                <img src="{{ $catThumb }}" alt="{{ $cat->name }}" class="sh-cat-thumb">
                                <span class="sh-cat-name">{{ $cat->name }}</span>
                            </a>
                        @endforeach
                    </div>
                    <a href="{{ route('categories.index') }}" class="sh-view-all-btn" style="margin-top: 10px;">
                        View All Categories
                    </a>
                </div>
            @else
                <a href="{{ route('categories.index') }}" class="sh-drawer-link {{ $isMobileCatOpen ? 'is-active' : '' }}">Categories</a>
            @endif

            <a href="{{ route('flash-sale') }}" class="sh-drawer-link is-sale {{ request()->routeIs('flash-sale') ? 'is-active' : '' }}">Flash Sale</a>
            <a href="{{ route('blogs.index') }}" class="sh-drawer-link {{ request()->routeIs('blogs.*') ? 'is-active' : '' }}">Blog</a>
            <a href="{{ route('contact') }}" class="sh-drawer-link {{ request()->routeIs('contact') ? 'is-active' : '' }}">Contact</a>
        </div>

        <div class="sh-drawer-foot">
            @if(auth('admin')->check())
                <a href="{{ route('admin.dashboard') }}" class="sh-drawer-cta is-admin">Admin Panel</a>
            @elseif(auth('web')->check())
                <div style="display:flex;flex-direction:column;gap:8px;">
                    <a href="{{ route('user.dashboard') }}" class="sh-drawer-cta">My Dashboard</a>
                    <form method="POST" action="{{ route('user.logout') }}">
                        @csrf
                        <button type="submit" class="sh-drawer-cta is-admin" style="width:100%;border:none;cursor:pointer;">Log Out</button>
                    </form>
                </div>
            @else
                <a href="{{ route('user.login') }}" class="sh-drawer-cta">Sign In / Register</a>
            @endif
        </div>
    </aside>
</div>

<script>
    (function () {
        var header = document.getElementById('site-header');
        if (header) {
            var onScroll = function () {
                header.classList.toggle('is-scrolled', window.scrollY > 8);
            };
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        }

        var toggle = document.getElementById('sh-search-toggle');
        var row = document.getElementById('sh-mobile-search');
        var input = document.getElementById('sh-mobile-search-input');
        if (toggle && row) {
            toggle.addEventListener('click', function () {
                row.classList.toggle('is-open');
                if (row.classList.contains('is-open') && input) {
                    setTimeout(function () { input.focus(); }, 50);
                }
            });
        }

        var catToggle = document.getElementById('sh-mobile-cat-toggle');
        var catPanel = document.getElementById('sh-mobile-cat-panel');
        if (catToggle && catPanel) {
            catToggle.addEventListener('click', function () {
                var open = catPanel.classList.toggle('is-open');
                catToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        }
    })();
</script>
