@extends('layouts.app')

@section('title', 'Categories')

@section('content')
<div class="bg-[#FAF9F6] min-h-screen font-sans pb-20">

    <!-- Top Minimal Breadcrumb -->
    <div class="border-b border-stone-200 bg-white hidden md:block">
        <div class="container mx-auto px-4 md:px-8 py-3">
            <nav class="text-[10px] font-bold uppercase tracking-[0.2em] text-stone-400">
                <a href="{{ route('home') }}" class="hover:text-rose-600 transition">Home</a>
                <span class="mx-2">/</span>
                <span class="text-stone-900">Categories</span>
            </nav>
        </div>
    </div>

    <div class="container mx-auto px-4 md:px-8 py-10 md:py-16">
        <div class="text-center mb-12">
            <h1 class="text-3xl md:text-5xl font-serif text-stone-900 mb-3">Shop By Category</h1>
            <p class="text-xs md:text-sm text-stone-500 font-light max-w-lg mx-auto">Browse our curated contemporary menswear collections.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
            @forelse($categories as $category)
                @php
                    $catImage = $category->image
                        ? asset('storage/' . $category->image)
                        : asset('frontend/images/hodie-1.jpeg');
                @endphp
                <a href="{{ route('category.products', $category->id) }}" class="group relative h-80 md:h-[420px] overflow-hidden bg-slate-100 flex items-end shadow-sm">
                    <img src="{{ $catImage }}" alt="{{ $category->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-900/20 to-transparent opacity-85"></div>
                    <div class="relative z-10 p-8 w-full flex justify-between items-end">
                        <div>
                            <h2 class="text-white text-2xl font-serif tracking-wide">{{ $category->name }}</h2>
                            <p class="text-slate-300 text-[10px] uppercase tracking-[0.2em] mt-1">{{ $category->products_count ?? 0 }} Pieces</p>
                        </div>
                        <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center group-hover:bg-white group-hover:text-slate-900 text-white transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full text-center py-16 text-stone-500 text-sm">
                    No active categories found.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
