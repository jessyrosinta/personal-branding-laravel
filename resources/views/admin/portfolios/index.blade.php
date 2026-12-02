@extends('layouts.app')

@section('title', 'Kelola portofolio')

@section('content')
<x-page-hero title="Kelola konten" text="Tambah, ubah, dan hapus proyek yang tampil di halaman Portofolio." />

<section class="section section--tight">
    <div class="container">
        <x-admin-tabs active="portfolios" />

        <div class="admin-bar">
            <p class="result-note" aria-live="polite">
                {{ $portfolios->total() }} proyek{{ filled(request('q')) ? ' cocok dengan "' . request('q') . '"' : '' }}.
            </p>
            <x-button :href="route('admin.portfolios.create')">Tambah proyek</x-button>
        </div>

        <x-list-tools :action="route('admin.portfolios.index')" placeholder="Judul, deskripsi, atau teknologi" />

        <div class="table-wrap">
            <table class="register">
                <caption class="sr-only">Daftar proyek portofolio</caption>
                <thead>
                    <tr>
                        <th scope="col">Gambar</th>
                        <x-sort-header column="title" label="Judul" />
                        <th scope="col">Teknologi</th>
                        <th scope="col">Status</th>
                        <x-sort-header column="date" label="Tanggal" />
                        <th scope="col"><span class="sr-only">Tindakan</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($portfolios as $portfolio)
                        <tr>
                            <td data-label="Gambar"><img class="register__thumb" src="{{ $portfolio->image_url }}" alt="" width="64" height="48" loading="lazy"></td>
                            <th scope="row" data-label="Judul">
                                <a href="{{ route('portfolio.show', $portfolio) }}">{{ $portfolio->title }}</a>
                                <span class="register__slug">/{{ $portfolio->slug }}</span>
                            </th>
                            <td data-label="Teknologi">{{ $portfolio->technologies->pluck('name')->join(', ') }}</td>
                            <td data-label="Status"><x-status-pill :status="$portfolio->status" /></td>
                            <td data-label="Tanggal"><time datetime="{{ $portfolio->project_date->toDateString() }}">{{ $portfolio->project_date->translatedFormat('j M Y') }}</time></td>
                            <td>
                                <div class="register__actions">
                                    <a class="btn btn--ghost btn--small" href="{{ route('admin.portfolios.edit', $portfolio) }}">Ubah<span class="sr-only"> {{ $portfolio->title }}</span></a>
                                    <x-confirm-delete :action="route('admin.portfolios.destroy', $portfolio)" :label="$portfolio->title" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="register__empty">Tidak ada proyek yang cocok. <a href="{{ route('admin.portfolios.index') }}">Tampilkan semua</a>.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $portfolios->links() }}
    </div>
</section>
@endsection
