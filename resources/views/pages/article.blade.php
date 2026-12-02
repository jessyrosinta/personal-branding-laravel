@extends('layouts.app')

@section('title', $article->title)
@section('meta_description', $article->excerpt)

@section('content')
<div class="reading-progress" data-reading-progress aria-hidden="true"></div>

<article class="post">
    <header class="container container--narrow post__header">
        <a class="back-link" href="{{ route('blog.index') }}">Kembali ke blog</a>
        <p class="post__meta">
            <a class="article-card__category" href="{{ route('blog.index', ['category' => $article->category->slug]) }}">{{ $article->category->name }}</a>
            <time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->translatedFormat('j F Y') }}</time>
            <span>{{ $article->reading_time }} menit baca</span>
        </p>
        <h1>{{ $article->title }}</h1>
    </header>

    <div class="container container--wide">
        <img class="post__banner" src="{{ $article->cover_url }}" alt="Sampul artikel {{ $article->title }}" width="640" height="420">
    </div>

    <div class="container container--narrow post__body">
        @foreach ($article->paragraphs as $paragraph)
            <p>{{ $paragraph }}</p>
        @endforeach
    </div>
</article>

{{-- Komentar pengunjung --}}
<section class="section section--sheet comments" id="komentar" aria-labelledby="komentar-heading">
    <div class="container container--narrow">
        <h2 id="komentar-heading">{{ $commentTotal }} komentar</h2>

        <form class="comment-form" method="POST" action="{{ route('blog.comments.store', $article) }}">
            @csrf
            <h3>Tulis komentar</h3>
            <div class="comment-form__row">
                <x-form-field name="name" label="Nama" :required="true">
                    <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="80" required @if ($errors->has('name')) aria-invalid="true" aria-describedby="name-error" @endif>
                </x-form-field>
                <x-form-field name="email" label="Email (tidak ditampilkan)">
                    <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="120" @if ($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif>
                </x-form-field>
            </div>
            <x-form-field name="body" label="Komentar" :required="true">
                <textarea id="body" name="body" rows="4" maxlength="1000" required @if ($errors->has('body')) aria-invalid="true" aria-describedby="body-error" @endif>{{ old('body') }}</textarea>
            </x-form-field>
            <button type="submit" class="btn btn--primary">Kirim komentar</button>
        </form>

        @if ($comments->count() > 0)
            <ol class="comment-list">
                @foreach ($comments as $comment)
                    <li class="comment">
                        <p class="comment__head">
                            <strong>{{ $comment->name }}</strong>
                            <time datetime="{{ $comment->created_at->toDateString() }}">{{ $comment->created_at->translatedFormat('j F Y') }}</time>
                        </p>
                        <p>{{ $comment->body }}</p>
                    </li>
                @endforeach
            </ol>

            {{ $comments->links() }}
        @else
            <p class="comment-empty">Belum ada komentar. Jadilah yang pertama menulis.</p>
        @endif
    </div>
</section>

@if ($otherArticles->count() > 0)
    <section class="section">
        <div class="container">
            <x-section-heading title="Baca juga" :href="route('blog.index')" link-label="Semua artikel" />
            <div class="article-grid article-grid--two">
                @foreach ($otherArticles as $other)
                    <x-article-card :article="$other" />
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection
