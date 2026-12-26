@extends('layouts.public')

@php
    $cleanName = \App\Support\NameCleaner::clean($user->name);
    $title = $portfolio->title . ' — Proyek ' . $cleanName;
    $description = 'Studi kasus proyek "' . $portfolio->title . '" oleh ' . $cleanName . '.';
    $categoryName = $portfolio->category?->name ?? 'Proyek';
@endphp

@section('content')
<nav class="text-sm text-ink-soft mb-6 font-mono" aria-label="Breadcrumb">
    <a href="{{ route('home') }}" class="hover:text-ice">Home</a> <span class="mx-1">/</span>
    <a href="{{ route('public.projects') }}" class="hover:text-ice">Proyek</a> <span class="mx-1">/</span>
    <span class="text-ink">{{ $portfolio->title }}</span>
</nav>

<article class="max-w-3xl mx-auto">
    <header class="mb-8">
        <span class="tag tag--accent mb-4 inline-block">{{ $categoryName }}</span>
        <h1 class="text-3xl font-bold text-ink">{{ $portfolio->title }}</h1>
    </header>

    <div class="bento-card overflow-hidden mb-8">
        <div class="aspect-[4/3] bg-frost">
            <img src="{{ asset('storage/portfolio/' . $portfolio->image) }}"
                 alt="{{ $portfolio->title }}"
                 width="800" height="600"
                 class="w-full h-full object-cover">
        </div>
    </div>

    <div class="bento-card p-6">
        <p class="section-label mb-2">Deskripsi Proyek</p>
        <p class="text-ink-soft leading-relaxed">
            Proyek ini dikategorikan sebagai <span class="font-medium text-ink">{{ $categoryName }}</span>.
            Lihat detail proyek pada tautan di bawah.
        </p>
    </div>

    @if ($portfolio->url)
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ $portfolio->url }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                <i data-lucide="external-link" class="w-4 h-4"></i> Kunjungi Proyek
            </a>
            <a href="{{ route('public.projects') }}" class="btn btn-secondary">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali
            </a>
        </div>
    @endif
</article>
@endsection
