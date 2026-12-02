@extends('layouts.app')

@section('title', 'Kelola blog')

@section('content')
<x-page-hero title="Kelola konten" text="Tambah, ubah, dan hapus artikel yang tampil di halaman Blog." />

<section class="section section--tight">
    <div class="container">
        <x-admin-tabs active="blogs" />

        <div class="admin-bar">
            <p class="result-note" aria-live="polite">
                {{ $blogs->total() }} artikel{{ filled(request('q')) ? ' cocok dengan "' . request('q') . '"' : '' }}.
            </p>
            <x-button :href="route('admin.blogs.create')">Tambah artikel</x-button>
        </div>

        <x-list-tools :action="route('admin.blogs.index')" placeholder="Judul, isi, atau kategori" :extra="['category']">
            <div class="list-tools__field">
                <label for="category">Kategori</label>
                <select id="category" name="category">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </x-list-tools>

        <div class="table-wrap">
            <table class="register">
                <caption class="sr-only">Daftar artikel blog</caption>
                <thead>
                    <tr>
                        <th scope="col">Sampul</th>
                        <x-sort-header column="title" label="Judul" />
                        <th scope="col">Kategori</th>
                        <x-sort-header column="date" label="Terbit" />
                        <th scope="col">Komentar</th>
                        <th scope="col"><span class="sr-only">Tindakan</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($blogs as $blog)
                        <tr>
                            <td data-label="Sampul"><img class="register__thumb" src="{{ $blog->cover_url }}" alt="" width="64" height="42" loading="lazy"></td>
                            <th scope="row" data-label="Judul">
                                <a href="{{ route('blog.show', $blog) }}">{{ $blog->title }}</a>
                                <span class="register__slug">/{{ $blog->slug }}</span>
                            </th>
                            <td data-label="Kategori">{{ $blog->category->name }}</td>
                            <td data-label="Terbit"><time datetime="{{ $blog->published_at->toDateString() }}">{{ $blog->published_at->translatedFormat('j M Y') }}</time></td>
                            <td data-label="Komentar">{{ $blog->comments_count }}</td>
                            <td>
                                <div class="register__actions">
                                    <a class="btn btn--ghost btn--small" href="{{ route('admin.blogs.edit', $blog) }}">Ubah<span class="sr-only"> {{ $blog->title }}</span></a>
                                    <x-confirm-delete :action="route('admin.blogs.destroy', $blog)" :label="$blog->title" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="register__empty">Tidak ada artikel yang cocok. <a href="{{ route('admin.blogs.index') }}">Tampilkan semua</a>.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $blogs->links() }}
    </div>
</section>
@endsection
