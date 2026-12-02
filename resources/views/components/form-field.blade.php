{{-- Satu isian formulir: label, kontrol (slot), petunjuk, dan pesan kesalahan validasi. --}}
@props(['name', 'label', 'hint' => null, 'required' => false])
@php $error = $errors->first($name); @endphp
<div class="field {{ $error ? 'has-error' : '' }}">
    <label for="{{ $name }}">{{ $label }}@if ($required)<span class="field__required" title="wajib diisi"> *</span>@endif</label>
    {{ $slot }}
    @if ($hint)
        <p class="field__hint" id="{{ $name }}-hint">{{ $hint }}</p>
    @endif
    @if ($error)
        <p class="field__error" id="{{ $name }}-error">{{ $error }}</p>
    @endif
</div>
