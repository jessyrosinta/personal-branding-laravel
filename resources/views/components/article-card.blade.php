{{-- Kartu artikel untuk beranda dan halaman Blog. $article adalah model App\Models\Blog. --}}
@props(['article', 'featured' => false])
@php $url = route('blog.show', $article); @endphp
<article class="article-card {{ $featured ? 'article-card--featured' : '' }}">
    <a class="article-card__media" href="{{ $url }}" tabindex="-1" aria-hidden="true">
        <img src="{{ $article->cover_url }}" alt="" width="640" height="420" loading="lazy">
    </a>
    <div class="article-card__body">
        <p class="article-card__meta">
            <span class="article-card__category">{{ $article->category->name }}</span>
            <time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->translatedFormat('j F Y') }}</time>
        </p>
        <h3><a href="{{ $url }}">{{ $article->title }}</a></h3>
        <p>{{ $article->excerpt }}</p>
        <div class="article-card__foot">
            <a class="text-link" href="{{ $url }}">Baca selengkapnya<span class="sr-only">: {{ $article->title }}</span></a>
            @isset($article->comments_count)
                <span class="article-card__count">{{ $article->comments_count }} komentar</span>
            @endisset
        </div>
    </div>
</article>
