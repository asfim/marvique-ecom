@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="mv-blog">
    <header class="mv-blog-hero">
        <a href="{{ route('blogs.index') }}" class="mv-blog-kicker">&larr; Back to Journal</a>
        <h1 class="mv-blog-post-title">{{ $post->title }}</h1>
        <p class="mv-blog-meta">{{ $post->created_at?->format('M d, Y') }} &middot; {{ $post->readingMinutes() }} min read &middot; {{ number_format($post->views) }} views</p>
    </header>

    <div class="mv-blog-wrap">
        <article class="mv-blog-article">
            @if($post->image)
                <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" class="mv-blog-cover">
            @endif
            <p class="mv-blog-lead">{{ $post->summary }}</p>
            <div class="mv-blog-body">{!! $post->bodyHtml() !!}</div>
        </article>

        @if($recentPosts->isNotEmpty())
            <section class="mv-blog-related">
                <h3>More from the Journal</h3>
                <div class="mv-blog-grid">
                    @foreach($recentPosts->take(3) as $recentPost)
                        @include('frontend.blogs._card', ['post' => $recentPost, 'featured' => false])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</div>
@endsection
