@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="bg-[#FAF9F6] min-h-screen py-12 md:py-16">
    <div class="container mx-auto px-4 md:px-8 max-w-4xl">
        <a href="{{ route('blogs.index') }}" class="text-[10px] font-bold uppercase tracking-[0.2em] text-stone-400 hover:text-stone-900">← Back to Journal</a>
        <article class="bg-white border border-stone-200 p-6 md:p-10 mt-6 shadow-sm">
            <p class="text-[10px] uppercase tracking-[0.2em] text-amber-700 mb-2">{{ $post->created_at?->format('M d, Y') }}</p>
            <h1 class="text-3xl md:text-4xl font-serif text-stone-900 mb-6">{{ $post->title }}</h1>
            @if($post->image)
                <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full max-h-[420px] object-cover mb-8">
            @endif
            <div class="rich-text-content text-stone-700 text-sm md:text-base leading-relaxed">
                {!! $post->content !!}
            </div>
        </article>
    </div>
</div>
@endsection
