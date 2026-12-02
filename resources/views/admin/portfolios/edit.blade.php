@extends('layouts.app')

@section('title', 'Ubah proyek')

@section('content')
<x-page-hero title="Ubah proyek" :text="$portfolio->title" />

<section class="section section--tight">
    <div class="container container--form">
        <x-admin-tabs active="portfolios" />
        @include('admin.portfolios._form', [
            'action' => route('admin.portfolios.update', $portfolio),
            'method' => 'PUT',
            'submitLabel' => 'Simpan perubahan',
        ])
    </div>
</section>
@endsection
