{{-- Panel besar untuk proyek unggulan di beranda. Warna mengikuti detail "theme". --}}
@props(['project', 'flip' => false])
@php $url = route('portfolio.show', $project); @endphp
<article class="feature theme-{{ $project->theme }} {{ $flip ? 'feature--flip' : '' }}">
    <div class="feature__body">
        <div class="feature__meta">
            <x-status-pill :status="$project->status" />
            <span>{{ $project->kind }}, {{ $project->year }}</span>
        </div>
        <h3>{{ $project->title }}</h3>
        <p class="feature__subtitle">{{ $project->subtitle }}</p>
        <p class="feature__text">{{ $project->description }}</p>

        <ul class="tag-list" aria-label="Teknologi">
            @foreach ($project->technologies as $technology)
                <x-tag :label="$technology->name" />
            @endforeach
        </ul>

        <div class="feature__actions">
            <x-button :href="$url" variant="light">Baca studi kasus</x-button>
            @if ($project->project_url)
                <x-button :href="$project->project_url" variant="outline-light" :external="true">{{ $project->url_label }}</x-button>
            @endif
        </div>
    </div>

    <a class="feature__media" @if ($project->detail('image_bg')) style="background: {{ $project->detail('image_bg') }}" @endif href="{{ $url }}" tabindex="-1" aria-hidden="true">
        <img src="{{ $project->image_url }}" alt="" width="640" height="480" loading="lazy">
    </a>
</article>
