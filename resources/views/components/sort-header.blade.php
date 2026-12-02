{{-- Judul kolom tabel admin yang bisa diklik untuk mengurutkan. Klik lagi untuk membalik arah. --}}
@props(['column', 'label'])
@php
    $current = request('sort', 'date');
    $direction = request('direction', 'desc');
    $isCurrent = $current === $column;
    $next = $isCurrent && $direction === 'asc' ? 'desc' : 'asc';
    $url = request()->fullUrlWithQuery(['sort' => $column, 'direction' => $next, 'page' => null]);
    $ariaSort = $isCurrent ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none';
@endphp
<th scope="col" aria-sort="{{ $ariaSort }}">
    <a class="sort-link {{ $isCurrent ? 'is-active' : '' }}" href="{{ $url }}">
        {{ $label }}
        <span aria-hidden="true">{{ $isCurrent ? ($direction === 'asc' ? '▲' : '▼') : '' }}</span>
    </a>
</th>
