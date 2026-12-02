@extends('layouts.app')

@section('title', 'Blog')
@section('meta_description', 'Catatan dari pekerjaan saya: membangun TARA dan Garuda Bersinar, kebendaharaan, serta pengolahan data.')

@section('content')
<x-page-hero
    title="Blog"
    text="Catatan dari pekerjaan sehari-hari: membangun TARA dan Garuda Bersinar, urusan kebendaharaan, dan cara membaca data pelaporan." />

<section class="section section--tight">
    <div class="container">
        @php $current = request('category'); @endphp

        <nav class="chips" aria-label="Filter kategori">
            <a class="chips__item {{ blank($current) ? 'is-active' : '' }}"
               href="{{ request()->fullUrlWithQuery(['category' => null, 'page' => null]) }}">Semua</a>
            @foreach ($categories as $category)
                <a class="chips__item {{ $current === $category->slug ? 'is-active' : '' }}"
                   href="{{ request()->fullUrlWithQuery(['category' => $category->slug, 'page' => null]) }}">{{ $category->name }} ({{ $category->blogs_count }})</a>
            @endforeach
        </nav>

        <x-list-tools :action="route('blog.index')" placeholder="Judul, isi, atau kategori" :extra="['category']">
            @if (filled($current))
                <input type="hidden" name="category" value="{{ $current }}">
            @endif
        </x-list-tools>

        <p class="result-note" aria-live="polite">
            {{ $articles->total() }} artikel ditemukan{{ filled(request('q')) ? ' untuk "' . request('q') . '"' : '' }}.
        </p>

        <div class="article-grid">
            @forelse ($articles as $article)
                <x-article-card :article="$article" />
            @empty
                <div class="empty-state">
                    <h2>Belum ada artikel yang cocok</h2>
                    <p>Coba kata kunci lain atau pilih kategori yang berbeda.</p>
                    <x-button :href="route('blog.index')" variant="ghost">Tampilkan semua artikel</x-button>
                </div>
            @endforelse
        </div>

        {{ $articles->links() }}
    </div>
</section>
@endsection
