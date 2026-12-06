@extends('layouts.app')

@section('title', 'Contemporary Menswear')

@section('content')
<div class="bg-[#FAF9F6] min-h-screen font-sans">

    <!-- 1. HERO SECTION -->
    <div class="relative w-full h-[75vh] sm:h-[80vh] lg:h-[85vh] flex items-center justify-start overflow-hidden bg-slate-950">

        <!-- Desktop Background Video (Hidden on Mobile) -->
        <video
            autoplay
            loop
            muted
            playsinline
            preload="auto"
            poster="{{ asset('frontend/images/hodie-1.jpeg') }}"
            class="hidden md:block absolute inset-0 w-full h-full object-cover object-center opacity-85 pointer-events-none"
        >
            <source src="{{ asset('frontend/videos/marvique_website_desktop.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>

        <!-- Mobile Background Video (Hidden on Desktop) -->
        <video
            autoplay
            loop
            muted
            playsinline
            preload="auto"
            poster="{{ asset('frontend/images/hodie-1.jpeg') }}"
            class="block md:hidden absolute inset-0 w-full h-full object-cover object-center opacity-85 pointer-events-none"
        >
            <source src="{{ asset('frontend/videos/marvique_website_mobile.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>

        <!-- Luxury Overlays for Readability -->
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/95 via-slate-950/75 to-slate-950/30"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-slate-950/30"></div>

        <!-- Hero Content -->
        <div class="relative z-10 px-6 sm:px-10 md:px-16 lg:px-24 w-full flex flex-col items-start max-w-4xl">
            <div class="bg-amber-400/15 border border-amber-400/30 backdrop-blur-md text-amber-300 text-[10px] md:text-xs font-bold uppercase tracking-[0.3em] px-4 py-1.5 mb-6 inline-block rounded-sm">
                New Menswear Collection
            </div>

            <h1 class="text-4xl sm:text-6xl md:text-7xl lg:text-8xl font-serif text-white mb-5 leading-[1.08] drop-shadow-md">
                Defined by <br>
                <span class="italic text-amber-400 font-normal">Character.</span>
            </h1>

            <p class="text-sm sm:text-base md:text-lg text-slate-300 mb-9 font-light max-w-lg leading-relaxed tracking-wide">
                Contemporary menswear crafted for uncompromising sophistication and effortless style.
            </p>

            <a href="{{ route('shop') }}" class="group relative inline-flex items-center justify-center bg-white text-slate-950 px-10 sm:px-12 py-4 font-bold uppercase tracking-[0.2em] text-xs hover:bg-amber-400 hover:text-slate-950 transition-all duration-300 shadow-[0_10px_30px_rgba(0,0,0,0.5)]">
                <span>Explore Collection</span>
                <svg class="w-4 h-4 ml-3 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </div>

    <!-- 2. CATEGORY SECTION -->
    <div class="py-16 md:py-24 bg-white">
        <div class="container mx-auto px-4 md:px-8">
            <div class="flex justify-between items-end mb-10">
                <h2 class="text-3xl md:text-4xl font-serif text-slate-900">Shop By Category</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
                @foreach($hotCategories->take(6) as $category)
                    @php
                        $catImage = $category->image
                            ? asset('storage/' . $category->image)
                            : asset('frontend/images/hodie-1.jpeg');
                    @endphp
                    <a href="{{ route('category.products', $category->id) }}" class="group relative h-72 md:h-[400px] overflow-hidden bg-slate-100 flex items-end">
                        <img src="{{ $catImage }}" alt="{{ $category->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-900/20 to-transparent opacity-80"></div>
                        <div class="relative z-10 p-8 w-full flex justify-between items-end">
                            <h3 class="text-white text-2xl font-serif tracking-wide">{{ $category->name }}</h3>
                            <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center group-hover:bg-white group-hover:text-slate-900 text-white transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 3. MAIN PRODUCT GRID -->
    <div class="container mx-auto px-4 md:px-8 py-16" id="shop">
        <div class="flex flex-col items-center mb-12 text-center">
            <h2 class="text-3xl md:text-4xl font-serif text-slate-900 mb-6">Trending Menswear</h2>

            <!-- Filter Tabs -->
            <div class="w-full overflow-x-auto scrollbar-hide">
                <div class="flex sm:flex-wrap justify-start sm:justify-center gap-6 md:gap-10 min-w-max pb-2 px-2 border-b border-slate-200">
                    <button type="button" data-home-tab="all" class="text-xs font-bold uppercase tracking-[0.15em] pb-3 border-b-2 transition-all border-amber-500 text-slate-900">
                        All Styles
                    </button>
                    @foreach($hotCategories as $category)
                        <button type="button" data-home-tab="{{ \Illuminate\Support\Str::slug($category->name) }}" class="text-xs font-bold uppercase tracking-[0.15em] pb-3 border-b-2 transition-all border-transparent text-slate-400 hover:text-slate-900">
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-3 gap-y-10 md:gap-x-6 md:gap-y-16">
            @forelse($bestSellingProducts as $product)
                @include('frontend.partials.product_card', ['product' => $product, 'cardStyle' => 'home'])
            @empty
                <div class="col-span-full py-12 text-center text-slate-500 text-sm">
                    No products available yet.
                </div>
            @endforelse
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('shop') }}" class="inline-block border-b-2 border-slate-900 text-slate-900 pb-1 font-bold uppercase tracking-[0.15em] text-xs hover:text-amber-600 hover:border-amber-600 transition">
                View All Products
            </a>
        </div>
    </div>

    <!-- 4. CRAFTSMANSHIP / TAILORING HIGHLIGHT SECTION -->
    <div class="bg-[#FDFBF7] border-y border-slate-200 py-16 md:py-24">
        <div class="container mx-auto px-4 md:px-8 max-w-6xl">
            <div class="flex flex-col md:flex-row items-center gap-10 md:gap-20">
                <div class="w-full md:w-1/2 flex justify-center relative">
                    <div class="absolute inset-0 bg-amber-100/40 rounded-full blur-3xl transform scale-75 -z-10"></div>
                    <img src="{{ asset('frontend/images/hodie-1.jpeg') }}" class="w-3/4 object-cover aspect-[4/5] rounded-t-full shadow-xl" alt="Tailoring Craftsmanship">
                </div>
                <div class="w-full md:w-1/2 text-left">
                    <span class="text-[10px] font-bold uppercase tracking-[0.3em] text-amber-700 mb-4 block">Tailoring Standard</span>
                    <h2 class="text-3xl md:text-5xl font-serif mb-8 leading-tight text-slate-900">Precision tailoring for the modern gentleman.</h2>

                    <div class="space-y-8">
                        <div class="flex items-start">
                            <div class="w-12 h-12 rounded-full bg-amber-50 text-amber-700 flex items-center justify-center shrink-0 mr-5 border border-amber-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold uppercase tracking-widest mb-2 text-slate-800">Breathable Fabrics</h4>
                                <p class="text-slate-500 text-sm leading-relaxed">Sourced from the finest mills to ensure all-day comfort without losing crisp structural form.</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="w-12 h-12 rounded-full bg-amber-50 text-amber-700 flex items-center justify-center shrink-0 mr-5 border border-amber-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold uppercase tracking-widest mb-2 text-slate-800">Impeccable Fit</h4>
                                <p class="text-slate-500 text-sm leading-relaxed">Engineered with modern athletic and regular cuts designed specifically to complement the male silhouette.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. CUSTOMER REVIEWS -->
    <div class="py-16 md:py-24 bg-white">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="text-center mb-14">
                <h2 class="text-3xl md:text-4xl font-serif text-slate-900 mb-3">Customer Notes</h2>
                <p class="text-sm text-slate-500 tracking-wide">Hear from gentlemen who dress with confidence.</p>
            </div>

            @php
                $displayReviews = [
                    ['name' => 'Tanvir Ahmed', 'rating' => 5, 'comment' => 'The fabric quality of the hoodies and sweatshirts is truly elite. Heavyweight 400 GSM fleece holds up remarkably well all winter.'],
                    ['name' => 'Fahim Chowdhury', 'rating' => 5, 'comment' => 'Ordering was seamless and delivery was surprisingly fast. The fit is true to size and the packaging feels exceptionally premium.'],
                    ['name' => 'Saiful Islam', 'rating' => 5, 'comment' => 'Clean cuts and sophisticated styling. Quickly became my go-to destination for contemporary streetwear and winter essentials.'],
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($displayReviews as $rev)
                    <div class="bg-[#FAF9F6] p-10 rounded-sm border border-slate-100 relative">
                        <svg class="w-8 h-8 text-amber-200 absolute top-6 left-6" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                        <div class="flex text-amber-500 mb-6 mt-6">
                            @for($s = 0; $s < $rev['rating']; $s++)
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            @endfor
                        </div>
                        <p class="text-slate-700 italic mb-8 text-sm leading-relaxed">"{{ $rev['comment'] }}"</p>
                        <div class="flex items-center">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest text-slate-900">{{ $rev['name'] }}</p>
                                <p class="text-[10px] text-amber-700 uppercase tracking-widest mt-0.5">Verified Buyer</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 6. NEWSLETTER -->
    <div class="bg-slate-900 py-20 text-white">
        <div class="container mx-auto px-4 text-center max-w-2xl">
            <h2 class="text-3xl font-serif text-amber-100 mb-4">Join The Gentleman's Club</h2>
            <p class="text-slate-400 mb-10 text-sm font-light">Subscribe to receive exclusive collection drops, style guides, and private member offers directly in your inbox.</p>
            <form id="newsletter-form" class="flex flex-col sm:flex-row gap-0 border border-slate-700 focus-within:border-amber-400 transition-colors rounded-sm overflow-hidden p-1">
                <input type="email" required placeholder="Enter your email address" class="flex-1 bg-transparent border-none px-6 py-4 text-sm focus:outline-none text-white placeholder-slate-500">
                <button type="submit" class="bg-amber-100 text-slate-950 px-8 py-4 font-bold uppercase tracking-widest text-[10px] hover:bg-white transition">Subscribe</button>
            </form>
        </div>
    </div>

</div>
@endsection

@push('tracking')
<script>
    window.MARVIQUE_PAGE_TRACKING = {
        page: 'home',
        pvEventId: @json('pv_home_' . uniqid() . '_' . time())
    };
</script>
@endpush
