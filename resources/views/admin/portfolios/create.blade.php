@extends('layouts.app')

@section('title', 'Tambah proyek')

@section('content')
<x-page-hero title="Tambah proyek" text="Isi data proyek. Alamat halaman (slug) dibuat otomatis dari judul." />

<section class="section section--tight">
    <div class="container container--form">
        <x-admin-tabs active="portfolios" />
        @include('admin.portfolios._form', [
            'action' => route('admin.portfolios.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan proyek',
        ])
    </div>
</section>
@endsection
