{{-- Navigasi antar bagian pengelolaan: Portofolio dan Blog. --}}
@props(['active'])
<nav class="admin-tabs" aria-label="Bagian pengelolaan">
    <a class="admin-tabs__link {{ $active === 'portfolios' ? 'is-active' : '' }}" href="{{ route('admin.portfolios.index') }}" @if ($active === 'portfolios') aria-current="page" @endif>Portofolio</a>
    <a class="admin-tabs__link {{ $active === 'blogs' ? 'is-active' : '' }}" href="{{ route('admin.blogs.index') }}" @if ($active === 'blogs') aria-current="page" @endif>Blog</a>
    <a class="admin-tabs__link admin-tabs__link--site" href="{{ route('home') }}">Lihat website</a>
</nav>
