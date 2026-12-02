@extends('layouts.app')

@section('title', 'Ubah artikel')

@section('content')
<x-page-hero title="Ubah artikel" :text="$blog->title" />

<section class="section section--tight">
    <div class="container container--form">
        <x-admin-tabs active="blogs" />
        @include('admin.blogs._form', [
            'action' => route('admin.blogs.update', $blog),
            'method' => 'PUT',
            'submitLabel' => 'Simpan perubahan',
        ])
    </div>
</section>
@endsection
