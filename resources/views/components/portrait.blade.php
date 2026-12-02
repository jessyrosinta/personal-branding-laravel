{{--
    Foto profil. Letakkan fotomu di public/assets/img/ dengan nama foto-jessy.jpg
    (juga boleh .jpeg, .png, atau .webp). Jika belum ada, dipakai ilustrasi inisial.

    variant: mark (bulat kecil di navbar), chip (bulat sedang), hero (besar di beranda),
             card (potret di halaman Tentang).
--}}
@props(['variant' => 'chip', 'alt' => ''])
@php
    $photo = null;
    foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
        $file = public_path('assets/img/foto-jessy.'.$ext);
        if (is_file($file)) {
            // ?v= memaksa browser memuat foto baru setelah kamu menggantinya
            $photo = asset('assets/img/foto-jessy.'.$ext).'?v='.filemtime($file);
            break;
        }
    }
    $big = in_array($variant, ['hero', 'card'], true);
@endphp
@if ($photo)
    <img class="portrait portrait--{{ $variant }}" src="{{ $photo }}" alt="{{ $alt }}" @if ($variant === 'hero') width="480" height="600" fetchpriority="high" @endif>
@elseif ($big)
    <div class="portrait portrait--{{ $variant }} portrait--empty" role="img" aria-label="{{ $alt }}">
        <span aria-hidden="true">{{ $profile['initials'] ?? 'JR' }}</span>
    </div>
@else
    <img class="portrait portrait--{{ $variant }}" src="{{ asset('assets/img/avatar.svg') }}" alt="{{ $alt }}" width="64" height="64">
@endif
