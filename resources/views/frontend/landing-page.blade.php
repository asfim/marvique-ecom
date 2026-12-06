@extends('layouts.app')

@section('title', $landingPage->meta_title ?: $product->name)

@section('content')
<div class="bg-[#FAF9F6] min-h-screen py-12 md:py-16 font-sans">
    <div class="container mx-auto px-4 md:px-8 max-w-5xl space-y-10">

        <div class="bg-white border border-stone-200 p-6 md:p-10 shadow-sm text-center">
            @if($landingPage->tagline)
                <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-amber-700 mb-3">{{ $landingPage->tagline }}</p>
            @endif
            <h1 class="text-3xl md:text-5xl font-serif text-stone-900 mb-4">{{ $landingPage->heading ?: $product->name }}</h1>
            @if($landingPage->description)
                <p class="text-sm text-stone-600 max-w-2xl mx-auto mb-6">{{ $landingPage->description }}</p>
            @endif

            <div class="flex justify-center items-baseline gap-3 mb-6">
                @if($landingPage->new_price)
                    <span class="text-3xl font-bold text-rose-700">৳{{ number_format((float) $landingPage->new_price, 0) }}</span>
                @endif
                @if($landingPage->old_price)
                    <span class="text-base text-stone-400 line-through">৳{{ number_format((float) $landingPage->old_price, 0) }}</span>
                @endif
            </div>

            <div class="flex flex-wrap justify-center gap-4 text-xs text-stone-600 mb-8">
                @if($landingPage->delivery_text)
                    <span class="bg-emerald-50 text-emerald-800 border border-emerald-200 px-3 py-1.5 font-semibold">{{ $landingPage->delivery_text }}</span>
                @endif
                @if($landingPage->return_text)
                    <span class="bg-stone-100 text-stone-800 border border-stone-200 px-3 py-1.5 font-semibold">{{ $landingPage->return_text }}</span>
                @endif
            </div>

            <a href="{{ route('product.details', $product->slug) }}" class="inline-block bg-stone-900 text-white px-10 py-4 text-xs font-bold uppercase tracking-[0.2em] hover:bg-rose-900 transition">
                Order Now
            </a>
        </div>

        @if(is_array($landingPage->features) && count($landingPage->features))
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($landingPage->features as $feature)
                    <div class="bg-white border border-stone-200 p-6">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-stone-900 mb-2">{{ $feature['title'] ?? '' }}</h3>
                        <p class="text-xs text-stone-600">{{ $feature['description'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        @endif

        @if(is_array($landingPage->testimonials) && count($landingPage->testimonials))
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($landingPage->testimonials as $testimonial)
                    <div class="bg-white border border-stone-200 p-6">
                        <p class="text-xs italic text-stone-700 mb-4">"{{ $testimonial['text'] ?? '' }}"</p>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-stone-900">{{ $testimonial['author'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</div>
@endsection
