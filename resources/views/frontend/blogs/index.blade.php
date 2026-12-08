@extends('layouts.app')

@section('title', 'Journal')

@section('content')
<div class="mv-blog">
    <header class="mv-blog-hero">
        <p class="mv-blog-kicker">Editorial</p>
        <h1>The Style <span>Journal</span></h1>
        <p>Streetwear stories, styling tips and the latest from the drop.</p>
    </header>

    <div class="mv-blog-wrap">
        @if($posts->isEmpty())
            <p class="mv-blog-empty">No journal posts yet.</p>
        @else
            @php($hasFeatured = $posts->onFirstPage())

            @if($hasFeatured)
                @include('frontend.blogs._card', ['post' => $posts->first(), 'featured' => true])
            @endif

            <div class="mv-blog-grid">
                @foreach($posts->getCollection()->skip($hasFeatured ? 1 : 0) as $post)
                    @include('frontend.blogs._card', ['post' => $post, 'featured' => false])
                @endforeach
            </div>

            @if($posts->hasPages())
                <nav class="mv-blog-pager" aria-label="Journal pages">
                    @if($posts->previousPageUrl())
                        <a href="{{ $posts->previousPageUrl() }}">&larr; Newer</a>
                    @endif
                    <span>Page {{ $posts->currentPage() }} of {{ $posts->lastPage() }}</span>
                    @if($posts->nextPageUrl())
                        <a href="{{ $posts->nextPageUrl() }}">Older &rarr;</a>
                    @endif
                </nav>
            @endif
        @endif
    </div>
</div>
@endsection
