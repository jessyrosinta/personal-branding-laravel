@extends('layouts.app')

@section('title', $project->title)
@section('meta_description', $project->description)

@section('content')
@php
    // Isi studi kasus yang panjang disimpan di kolom JSON "details". Proyek yang dibuat
    // lewat halaman admin biasanya belum punya isian itu, jadi setiap bagian dicek dulu.
    $problem = $project->detail('problem', []);
    $solution = $project->detail('solution', []);
    $facts = $project->detail('facts', []);
    $features = $project->detail('features', []);
    $access = $project->detail('access', []);
    $roadmap = $project->detail('roadmap', []);
@endphp

<section class="case-hero">
    <div class="container">
        <a class="back-link" href="{{ route('portfolio') }}">Kembali ke portofolio</a>

        <div class="case-hero__grid">
            <div>
                <x-status-pill :status="$project->status" />
                <h1>{{ $project->title }}</h1>
                @if ($project->detail('full_title'))
                    <p class="case-hero__full">{{ $project->detail('full_title') }}</p>
                @endif
                <p class="case-hero__lead">{{ $project->subtitle ?: $project->description }}</p>

                @if ($project->project_url)
                    <x-button :href="$project->project_url" :external="true">Kunjungi {{ $project->url_label }}</x-button>
                @endif
            </div>

            <dl class="case-hero__facts">
                @if ($project->role)
                    <div><dt>Peran</dt><dd>{{ $project->role }}</dd></div>
                @endif
                @if ($project->detail('origin'))
                    <div><dt>Asal mula</dt><dd>{{ $project->detail('origin') }}</dd></div>
                @endif
                @if ($project->detail('organization'))
                    <div><dt>Organisasi</dt><dd>{{ $project->detail('organization') }}</dd></div>
                @endif
                <div><dt>Tanggal</dt><dd>{{ $project->project_date->translatedFormat('j F Y') }}</dd></div>
                <div><dt>Jenis</dt><dd>{{ $project->kind }}</dd></div>
            </dl>
        </div>
    </div>
</section>

<div class="container case-banner" @if ($project->detail('image_bg')) style="background: {{ $project->detail('image_bg') }}" @endif>
    <img src="{{ $project->image_url }}" alt="Ilustrasi {{ $project->title }}" width="640" height="480">
</div>

<div class="container case">
    @if ($project->detail('access_note'))
        <p class="callout">{{ $project->detail('access_note') }}</p>
    @endif

    @if (! empty($facts))
        <dl class="case-facts">
            @foreach ($facts as $fact)
                <div>
                    <dt>{{ $fact['value'] }}</dt>
                    <dd>{{ $fact['label'] }}</dd>
                </div>
            @endforeach
        </dl>
    @endif

    @if (! empty($problem) || ! empty($solution))
        <section class="case__split">
            <div>
                <h2>Masalah yang dihadapi</h2>
                @foreach ($problem as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
            <div>
                <h2>Cara menjawabnya</h2>
                @foreach ($solution as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </section>
    @else
        <section class="case__section">
            <h2>Tentang proyek ini</h2>
            <p class="case__plain">{{ $project->description }}</p>
        </section>
    @endif

    @if (! empty($features))
        <section class="case__section" aria-labelledby="fitur-heading">
            <h2 id="fitur-heading">Fitur utama</h2>
            <dl class="feature-grid">
                @foreach ($features as $feature)
                    <div>
                        <dt>{{ $feature['title'] }}</dt>
                        <dd>{{ $feature['text'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>
    @endif

    @if (! empty($access))
        <section class="case__section" aria-labelledby="peran-heading">
            <h2 id="peran-heading">{{ $project->detail('access_title', 'Peran pengguna') }}</h2>
            <table class="role-table">
                <thead>
                    <tr><th scope="col">Peran</th><th scope="col">Yang bisa dikerjakan</th></tr>
                </thead>
                <tbody>
                    @foreach ($access as $role)
                        <tr><th scope="row">{{ $role['name'] }}</th><td>{{ $role['text'] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    @endif

    <section class="case__section" aria-labelledby="teknologi-heading">
        <h2 id="teknologi-heading">Teknologi dan keahlian</h2>
        <ul class="tag-list">
            @foreach ($project->technologies as $technology)
                <x-tag :label="$technology->name" />
            @endforeach
        </ul>
    </section>

    @if (! empty($roadmap))
        <section class="case__section" aria-labelledby="roadmap-heading">
            <h2 id="roadmap-heading">{{ $project->detail('roadmap_title', 'Rencana pengembangan') }}</h2>
            <ul class="check-list">
                @foreach ($roadmap as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        </section>
    @endif

    <div class="case__end">
        <x-button :href="route('portfolio')" variant="ghost">Lihat proyek lainnya</x-button>
    </div>
</div>
@endsection
