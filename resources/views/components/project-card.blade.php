{{-- Kartu proyek untuk halaman Portofolio. $project adalah model App\Models\Portfolio. --}}
@props(['project'])
@php $url = route('portfolio.show', $project); @endphp
<article class="project-card">
    <a class="project-card__media" @if ($project->detail('image_bg')) style="background: {{ $project->detail('image_bg') }}" @endif href="{{ $url }}" tabindex="-1" aria-hidden="true">
        <img src="{{ $project->image_url }}" alt="" width="640" height="480" loading="lazy">
    </a>

    <div class="project-card__body">
        <div class="project-card__meta">
            <x-status-pill :status="$project->status" />
            <span>{{ $project->kind }}, {{ $project->year }}</span>
        </div>

        <h3><a href="{{ $url }}">{{ $project->title }}</a></h3>
        @if ($project->subtitle)
            <p class="project-card__subtitle">{{ $project->subtitle }}</p>
        @endif
        <p>{{ $project->description }}</p>

        <ul class="tag-list" aria-label="Teknologi">
            @foreach ($project->technologies as $technology)
                <x-tag :label="$technology->name" />
            @endforeach
        </ul>

        <div class="project-card__actions">
            <a class="text-link" href="{{ $url }}">Lihat detail<span class="sr-only">: {{ $project->title }}</span></a>
            @if ($project->project_url)
                <a class="text-link text-link--external" href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer">{{ $project->url_label }}<span aria-hidden="true"> ↗</span><span class="sr-only"> (membuka tab baru)</span></a>
            @endif
        </div>
    </div>
</article>
