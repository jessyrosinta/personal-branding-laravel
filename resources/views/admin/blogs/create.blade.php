@extends('layouts.app')

@section('title', 'Tambah artikel')

@section('content')
<x-page-hero title="Tambah artikel" text="Tulis artikel baru. Alamat halaman (slug) dibuat otomatis dari judul." />

<section class="section section--tight">
    <div class="container container--form">
        <x-admin-tabs active="blogs" />
        @include('admin.blogs._form', [
            'action' => route('admin.blogs.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan artikel',
        ])
    </div>
</section>
@endsection
