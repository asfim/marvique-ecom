@extends('layouts.app')

@section('title', 'Flash Sale')

@section('content')
<div class="bg-[#FAF9F6] min-h-screen py-12 md:py-16">
    <div class="container mx-auto px-4 md:px-8">
        <div class="text-center mb-12">
            <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-rose-700 mb-2">Limited Time Offers</p>
            <h1 class="text-3xl md:text-5xl font-serif text-stone-900 mb-3">Flash Sale</h1>
            <p class="text-xs md:text-sm text-stone-500 font-light max-w-lg mx-auto">Exclusive seasonal savings on selected contemporary menswear.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
            @forelse($products as $product)
                @include('frontend.partials.product_card', ['product' => $product, 'cardStyle' => 'catalog', 'loopIndex' => $loop->iteration])
            @empty
                <div class="col-span-full text-center py-16 text-stone-500 text-sm">
                    No sale items available at the moment.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
