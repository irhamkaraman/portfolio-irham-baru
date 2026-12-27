@extends('layouts.public')

@php
    $cleanName = \App\Support\NameCleaner::clean($user->name);
    $title = $portfolio->title . ' — Proyek ' . $cleanName;
    $description = 'Studi kasus proyek "' . $portfolio->title . '" oleh ' . $cleanName . '.';
    $categoryName = $portfolio->category?->name ?? 'Proyek';
@endphp

@section('content')
<article class="max-w-4xl mx-auto px-4 sm:px-6 pt-20 md:pt-28 pb-24 md:pb-32">
    {{-- Breadcrumb --}}
    <nav class="eyebrow !tracking-[0.14em] text-muted-foreground mb-10" aria-label="Breadcrumb">
        <a data-cursor="small" href="{{ route('home') }}" class="hover:text-primary">Home</a>
        <span class="mx-2">/</span>
        <a data-cursor="small" href="{{ route('public.projects') }}" class="hover:text-primary">Projects</a>
        <span class="mx-2">/</span>
        <span class="text-primary">{{ $portfolio->title }}</span>
    </nav>

    <header class="mb-12">
        <p class="eyebrow mb-5">{{ $categoryName }}</p>
        <h1 data-cursor="blend" class="font-display text-[clamp(36px,6vw,80px)] leading-[0.95] text-foreground">{{ $portfolio->title }}</h1>
    </header>

    <div class="aspect-[4/3] overflow-hidden rounded-2xl border border-line bg-card mb-12">
        <img src="{{ asset('storage/portfolio/' . $portfolio->image) }}"
             alt="{{ $portfolio->title }}"
             width="1200" height="900"
             class="w-full h-full object-cover">
    </div>

    <div class="border-t border-line pt-10">
        <p class="eyebrow mb-4">Project overview</p>
        <p class="text-foreground leading-relaxed text-lg">
            Proyek ini dikategorikan sebagai <span class="text-primary font-medium">{{ $categoryName }}</span>.
            Lihat detail proyek pada tautan di bawah.
        </p>
    </div>

    @if ($portfolio->url)
        <div class="mt-12 flex flex-wrap gap-4">
            <a href="{{ $portfolio->url }}" data-magnetic target="_blank" rel="noopener noreferrer" class="btn-coral">
                <i data-lucide="external-link" class="w-4 h-4"></i> Visit Project
            </a>
            <a href="{{ route('public.projects') }}" data-magnetic class="btn-black">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Back
            </a>
        </div>
    @endif
</article>
@endsection
