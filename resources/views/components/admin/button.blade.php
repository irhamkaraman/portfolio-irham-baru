{{-- Komponen tombol admin Arctic Bento Grid --}}
{{-- Props: variant (primary|ghost|danger|subtle), type (button|submit|link), href, icon, size --}}
@props([
    'variant' => 'primary',
    'type' => 'button',
    'href' => null,
    'icon' => '',
    'size' => 'md',
])

@php
    $base = 'inline-flex items-center justify-center gap-1.5 font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ice rounded-lg';
    $sizes = [
        'sm' => 'px-2.5 py-1.5 text-xs',
        'md' => 'px-3.5 py-2 text-sm',
    ][$size] ?? 'px-3.5 py-2 text-sm';
    $variants = [
        'primary' => 'bg-ice text-white hover:bg-ice-dark',
        'ghost' => 'border border-line text-ink-soft hover:text-ink hover:border-line-strong hover:bg-frost',
        'subtle' => 'bg-frost text-ink-soft hover:text-ink',
        'danger' => 'border border-red-200 text-red-600 hover:bg-red-50 hover:border-red-300',
    ][$variant] ?? 'bg-ice text-white hover:bg-ice-dark';
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "$base $sizes $variants"]) }}>
        @if($icon)<i data-lucide="{{ $icon }}" class="w-4 h-4"></i>@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "$base $sizes $variants"]) }}>
        @if($icon)<i data-lucide="{{ $icon }}" class="w-4 h-4"></i>@endif
        {{ $slot }}
    </button>
@endif
