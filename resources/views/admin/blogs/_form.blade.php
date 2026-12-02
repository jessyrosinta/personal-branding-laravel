{{-- Formulir artikel yang dipakai bersama oleh halaman tambah dan ubah (lihat catatan di portfolios/_form). --}}
@php
    $dateValue = old('published_at', optional($blog->published_at)->toDateString());
@endphp

@if ($errors->any())
    <div class="flash flash--error" role="alert">
        <strong>Data belum bisa disimpan.</strong> Periksa {{ $errors->count() }} isian yang ditandai di bawah.
    </div>
@endif

<form class="form" method="POST" action="{{ $action }}" enctype="multipart/form-data" novalidate>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <x-form-field name="title" label="Judul" :required="true">
        <input type="text" id="title" name="title" value="{{ old('title', $blog->title) }}" maxlength="150" required @if ($errors->has('title')) aria-invalid="true" aria-describedby="title-error" @endif>
    </x-form-field>

    <div class="form__row">
        <x-form-field name="category_id" label="Kategori" :required="true">
            <select id="category_id" name="category_id" required @if ($errors->has('category_id')) aria-invalid="true" aria-describedby="category_id-error" @endif>
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $blog->category_id) === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </x-form-field>

        <x-form-field name="published_at" label="Tanggal terbit" :required="true">
            <input type="date" id="published_at" name="published_at" value="{{ $dateValue }}" required @if ($errors->has('published_at')) aria-invalid="true" aria-describedby="published_at-error" @endif>
        </x-form-field>
    </div>

    <x-form-field name="content" label="Isi artikel" hint="Pisahkan paragraf dengan satu baris kosong. Minimal 100 karakter." :required="true">
        <textarea id="content" name="content" rows="14" required aria-describedby="content-hint @if ($errors->has('content')) content-error @endif" @if ($errors->has('content')) aria-invalid="true" @endif>{{ old('content', $blog->content) }}</textarea>
    </x-form-field>

    <x-form-field name="cover_image" label="Gambar sampul" hint="JPG, PNG, atau WEBP, maksimal 5 MB. Bila kosong, dipakai ilustrasi bawaan kategori.">
        @if ($blog->cover_image)
            <div class="current-image">
                <img src="{{ $blog->cover_url }}" alt="Sampul saat ini: {{ $blog->title }}" width="160" height="105">
                <p>Sampul saat ini. Unggah berkas baru untuk menggantinya.</p>
            </div>
        @endif
        <input type="file" id="cover_image" name="cover_image" accept="image/jpeg,image/png,image/webp" aria-describedby="cover_image-hint @if ($errors->has('cover_image')) cover_image-error @endif" @if ($errors->has('cover_image')) aria-invalid="true" @endif>
    </x-form-field>

    <div class="form__actions">
        <button type="submit" class="btn btn--primary">{{ $submitLabel }}</button>
        <a class="btn btn--ghost" href="{{ route('admin.blogs.index') }}">Batal</a>
    </div>
</form>
