@extends('layouts.app')

@section('title', 'Portofolio')
@section('meta_description', 'Sistem yang sudah online dan studi kasus perancangan oleh '.$profile['name'].'.')

@section('content')
<x-page-hero
    title="Portofolio"
    text="Sistem yang berjalan di lingkungan kerja saya, ditambah studi kasus perancangan yang saya kerjakan untuk belajar." />

<section class="section section--tight">
    <div class="container">
        @php
            $type = request('type');
            $chips = [
                [null, 'Semua', $counts['all']],
                ['live', 'Sudah online', $counts['live']],
                ['study', 'Studi kasus', $counts['study']],
            ];
        @endphp

        <nav class="chips" aria-label="Filter jenis proyek">
            @foreach ($chips as [$value, $label, $count])
                <a class="chips__item {{ $type === $value || ($value === null && ! in_array($type, ['live', 'study'], true)) ? 'is-active' : '' }}"
                   href="{{ request()->fullUrlWithQuery(['type' => $value, 'page' => null]) }}">{{ $label }} ({{ $count }})</a>
            @endforeach
        </nav>

        <x-list-tools :action="route('portfolio')" placeholder="Judul, deskripsi, atau teknologi" :extra="['type']">
            @if (in_array($type, ['live', 'study'], true))
                <input type="hidden" name="type" value="{{ $type }}">
            @endif
        </x-list-tools>

        <p class="result-note" aria-live="polite">
            {{ $projects->total() }} proyek ditemukan{{ filled(request('q')) ? ' untuk "' . request('q') . '"' : '' }}.
        </p>

        <div class="project-list">
            @forelse ($projects as $project)
                <x-project-card :project="$project" />
            @empty
                <div class="empty-state">
                    <h2>Belum ada proyek yang cocok</h2>
                    <p>Coba kata kunci lain atau hapus filter untuk melihat semua proyek.</p>
                    <x-button :href="route('portfolio')" variant="ghost">Tampilkan semua proyek</x-button>
                </div>
            @endforelse
        </div>

        {{ $projects->links() }}
    </div>
</section>
@endsection
