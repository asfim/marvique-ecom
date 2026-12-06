@php
    $companySettings = \App\Models\HomepageSetting::get('company_settings', []);
    $siteName = $companySettings['site_name'] ?? 'Marvique';
    $logoUrl = asset('frontend/images/logo-new-marviq-transparent.png');
@endphp

<nav class="bg-white/95 backdrop-blur-md border-b border-slate-200 sticky top-0 z-40 transition-all duration-300">
    <div class="container mx-auto px-4 md:px-8 py-4 flex justify-between items-center">

        <!-- Mobile Hamburger Button -->
        <button type="button" data-open-mobile-menu class="md:hidden text-slate-900 hover:text-amber-600 transition" aria-label="Open menu">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>

        <!-- Left: Navigation Links (Desktop) -->
        <div class="hidden md:flex items-center space-x-8 w-1/3">
            <a href="{{ route('home') }}" class="text-[10px] font-bold uppercase tracking-[0.2em] {{ request()->routeIs('home') ? 'text-slate-900' : 'text-slate-500 hover:text-slate-900' }} hover:text-amber-600 transition">Home</a>
            <a href="{{ route('shop') }}" class="text-[10px] font-bold uppercase tracking-[0.2em] {{ request()->routeIs('shop') ? 'text-slate-900' : 'text-slate-500 hover:text-slate-900' }} hover:text-amber-600 transition">The Collection</a>
            <a href="{{ route('categories.index') }}" class="text-[10px] font-bold uppercase tracking-[0.2em] {{ request()->routeIs('categories.index', 'category.products') ? 'text-slate-900' : 'text-slate-500 hover:text-slate-900' }} hover:text-amber-600 transition">Categories</a>
        </div>

        <!-- Center: Logo -->
        <div class="flex justify-center w-full md:w-[180px]">
            <a href="{{ route('home') }}" class="flex items-center justify-center">
                <img src="{{ $logoUrl }}" alt="{{ $siteName }}" class="h-10 md:h-12 w-auto object-contain">
            </a>
        </div>

        <!-- Right: Search, Account & Cart -->
        <div class="flex items-center space-x-5 justify-end w-1/3">

            <!-- Minimal Live Search (Desktop) -->
            <div class="relative hidden lg:block" data-live-search>
                <div class="flex items-center border-b border-slate-300 pb-1">
                    <svg class="w-4 h-4 text-slate-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input type="text" placeholder="Search menswear..." class="bg-transparent border-none focus:ring-0 p-0 text-xs font-medium w-40 text-slate-900 placeholder-slate-400">
                </div>
                <div data-search-results class="hidden absolute right-0 mt-4 w-80 bg-white shadow-2xl border border-slate-100 z-50"></div>
            </div>

            <!-- Account Link -->
            @if(auth('admin')->check())
                <a href="{{ route('admin.dashboard') }}" class="hidden md:block text-[10px] font-bold uppercase tracking-[0.2em] text-amber-700 hover:text-slate-900 transition">Admin Panel</a>
            @elseif(auth('web')->check())
                <a href="{{ route('user.dashboard') }}" class="hidden md:block text-[10px] font-bold uppercase tracking-[0.2em] text-slate-900 hover:text-amber-600 transition">Account</a>
            @else
                <a href="{{ route('user.login') }}" class="hidden md:block text-[10px] font-bold uppercase tracking-[0.2em] text-slate-900 hover:text-amber-600 transition">Log In</a>
            @endif

            <!-- Cart Icon -->
            <a href="{{ route('cart') }}" class="relative inline-flex items-center p-2 text-gray-700 hover:text-blue-600 transition duration-300" aria-label="Shopping Bag">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <span data-cart-badge class="hidden absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-red-600 rounded-full transform translate-x-1/4 -translate-y-1/4">0</span>
            </a>
        </div>
    </div>

    <!-- MOBILE MENU DRAWER -->
    <div id="mobile-menu-drawer" class="hidden fixed inset-0 z-50 md:hidden">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" data-close-mobile-menu></div>

        <!-- Drawer Panel -->
        <div class="fixed inset-y-0 left-0 w-[80vw] max-w-sm bg-white shadow-2xl flex flex-col">
            <!-- Drawer Header -->
            <div class="flex items-center justify-between p-5 border-b border-slate-100 shrink-0">
                <div class="flex justify-start w-full md:w-[180px]">
                    <a href="{{ route('home') }}" class="flex items-center justify-center">
                        <img src="{{ $logoUrl }}" alt="{{ $siteName }}" class="h-10 md:h-12 w-auto object-contain">
                    </a>
                </div>
                <button type="button" data-close-mobile-menu class="text-slate-400 hover:text-slate-900 transition bg-slate-50 p-1.5 rounded-full" aria-label="Close menu">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Drawer Body -->
            <div class="p-6 flex flex-col space-y-8 flex-1 overflow-y-auto">
                <!-- Mobile Search -->
                <div class="relative" data-live-search>
                    <input type="text" placeholder="Search menswear..." class="w-full bg-slate-50 border border-slate-200 px-4 py-3 text-xs focus:border-amber-400 focus:ring-0 text-slate-900">
                    <svg class="w-4 h-4 text-slate-400 absolute right-4 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <div data-search-results class="hidden bg-white border border-slate-100 mt-1 z-10 relative"></div>
                </div>

                <!-- Mobile Nav Links -->
                <nav class="flex flex-col space-y-6">
                    <a href="{{ route('home') }}" class="text-xs font-bold uppercase tracking-[0.2em] {{ request()->routeIs('home') ? 'text-slate-900' : 'text-slate-500 hover:text-slate-900' }} transition">Home</a>
                    <a href="{{ route('shop') }}" class="text-xs font-bold uppercase tracking-[0.2em] {{ request()->routeIs('shop') ? 'text-slate-900' : 'text-slate-500 hover:text-slate-900' }} transition">The Collection</a>
                    <a href="{{ route('categories.index') }}" class="text-xs font-bold uppercase tracking-[0.2em] {{ request()->routeIs('categories.index', 'category.products') ? 'text-slate-900' : 'text-slate-500 hover:text-slate-900' }} transition">Categories</a>
                    <a href="{{ route('cart') }}" class="text-xs font-bold uppercase tracking-[0.2em] {{ request()->routeIs('cart') ? 'text-slate-900' : 'text-slate-500 hover:text-slate-900' }} transition">Shopping Bag</a>
                </nav>
            </div>

            <!-- Drawer Footer -->
            <div class="p-6 border-t border-slate-100 bg-slate-50 shrink-0">
                @if(auth('admin')->check())
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center text-xs font-bold uppercase tracking-widest text-amber-700">
                        <svg class="w-4 h-4 mr-3 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                        Admin Panel
                    </a>
                @elseif(auth('web')->check())
                    <a href="{{ route('user.dashboard') }}" class="flex items-center text-xs font-bold uppercase tracking-widest text-slate-900">
                        <svg class="w-4 h-4 mr-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        My Account
                    </a>
                @else
                    <a href="{{ route('user.login') }}" class="flex items-center text-xs font-bold uppercase tracking-widest text-slate-900">
                        <svg class="w-4 h-4 mr-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                        </svg>
                        Log In
                    </a>
                @endif
            </div>
        </div>
    </div>
</nav>
