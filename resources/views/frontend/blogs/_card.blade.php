<article @class(['mv-blog-card', 'mv-blog-card--featured' => $featured ?? false])>
    <a href="{{ route('blogs.show', $post->slug) }}" class="mv-blog-media" tabindex="-1" aria-hidden="true">
        @if($post->image)
            <img src="{{ $post->imageUrl() }}" alt="" loading="lazy">
        @else
            <span>{{ mb_substr($post->title, 0, 1) }}</span>
        @endif
    </a>
    <div class="mv-blog-content">
        <p class="mv-blog-meta">{{ $post->created_at?->format('M d, Y') }} &middot; {{ $post->readingMinutes() }} min read</p>
        <h2><a href="{{ route('blogs.show', $post->slug) }}">{{ $post->title }}</a></h2>
        <p class="mv-blog-summary">{{ \Illuminate\Support\Str::limit(strip_tags($post->summary), ($featured ?? false) ? 220 : 120) }}</p>
        <a href="{{ route('blogs.show', $post->slug) }}" class="mv-blog-more">Read Article &rarr;</a>
    </div>
</article>
