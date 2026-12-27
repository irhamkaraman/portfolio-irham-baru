{{-- Komponen input slug dengan auto-generate vanilla JS (CSP-safe, no Alpine) --}}
{{-- Props: name, label, value, placeholder, hint, required, source (selector input judul) --}}
@props([
    'name' => 'slug',
    'label' => 'Slug',
    'value' => '',
    'placeholder' => 'Otomatis dari judul',
    'hint' => 'Otomatis dibuat dari judul (huruf kecil, kebab-case). Bisa diedit manual.',
    'required' => false,
    'source' => '#title',
])

@php
    $old = old($name, $value);
    $isError = $errors->has($name);
@endphp

<div class="space-y-1.5" data-slug-field data-slug-source="{{ $source }}">
    @if($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-ink">
            {{ $label }}
            @if($required)<span class="text-ice">*</span>@endif
        </label>
    @endif

    <input id="{{ $name }}" name="{{ $name }}" type="text"
        value="{{ $old }}"
        placeholder="{{ $placeholder }}"
        data-slug-target
        autocomplete="off"
        spellcheck="false"
        {{ $required ? 'required' : '' }}
        @class([
            'field-input w-full font-mono text-sm',
            'field-input--error' => $isError,
        ]) />

    @if($isError)
        <p class="text-sm text-red-600" role="alert">{{ $errors->first($name) }}</p>
    @elseif($hint)
        <p class="text-sm text-ink-soft">{{ $hint }}</p>
    @endif
</div>
