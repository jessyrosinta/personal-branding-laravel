{{--
    Formulir pencarian dan pengurutan untuk halaman daftar (publik maupun admin).
    Formulir memakai method GET, sehingga hasilnya bisa dibagikan lewat URL dan paginasi
    tetap membawa filter yang sama (withQueryString di controller).
    Slot dipakai untuk filter tambahan, misalnya pilihan kategori.
--}}
@props(['action', 'placeholder' => 'Cari...', 'extra' => []])
@php
    $sort = request('sort', 'date');
    $direction = request('direction', 'desc');
    $active = filled(request('q')) || request()->hasAny(['sort', 'direction', ...$extra]);
@endphp
<form class="list-tools" method="GET" action="{{ $action }}" role="search">
    <div class="list-tools__field list-tools__field--search">
        <label for="q">Cari</label>
        <input type="search" id="q" name="q" value="{{ request('q') }}" placeholder="{{ $placeholder }}" maxlength="100">
    </div>

    {{ $slot }}

    <div class="list-tools__field">
        <label for="sort">Urutkan menurut</label>
        <select id="sort" name="sort">
            <option value="date" @selected($sort === 'date')>Tanggal</option>
            <option value="title" @selected($sort === 'title')>Judul</option>
        </select>
    </div>

    <div class="list-tools__field">
        <label for="direction">Arah</label>
        <select id="direction" name="direction">
            <option value="desc" @selected($direction === 'desc')>Menurun (Z-A, terbaru dulu)</option>
            <option value="asc" @selected($direction === 'asc')>Menaik (A-Z, terlama dulu)</option>
        </select>
    </div>

    <div class="list-tools__actions">
        <button type="submit" class="btn btn--primary btn--small">Terapkan</button>
        @if ($active)
            <a class="text-link" href="{{ $action }}">Reset</a>
        @endif
    </div>
</form>
