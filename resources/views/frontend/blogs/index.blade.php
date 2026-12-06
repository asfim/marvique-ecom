@extends('layouts.app')

@section('title', 'Journal')

@section('content')
<div class="bg-[#FAF9F6] min-h-screen py-12 md:py-16">
    <div class="container mx-auto px-4 md:px-8 max-w-6xl">
        <div class="text-center mb-12">
            <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-amber-700 mb-2">Editorial</p>
            <h1 class="text-3xl md:text-5xl font-serif text-stone-900">The Style Journal</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($posts as $post)
                <article class="bg-white border border-stone-200 overflow-hidden flex flex-col">
                    @if($post->image)
                        <a href="{{ route('blogs.show', $post->slug) }}" class="aspect-[16/10] bg-stone-100 block overflow-hidden">
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                        </a>
                    @endif
                    <div class="p-6 flex flex-col flex-1">
                        <p class="text-[10px] uppercase tracking-[0.2em] text-stone-400 mb-2">{{ $post->created_at?->format('M d, Y') }}</p>
                        <h2 class="text-lg font-serif text-stone-900 mb-3">
                            <a href="{{ route('blogs.show', $post->slug) }}" class="hover:text-amber-700 transition">{{ $post->title }}</a>
                        </h2>
                        <p class="text-xs text-stone-500 leading-relaxed mb-4 flex-1">{{ \Illuminate\Support\Str::limit(strip_tags($post->excerpt ?? $post->content ?? ''), 120) }}</p>
                        <a href="{{ route('blogs.show', $post->slug) }}" class="text-[10px] font-bold uppercase tracking-[0.2em] text-stone-900 hover:text-amber-700">Read Article →</a>
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center py-16 text-stone-500 text-sm">No journal posts yet.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
