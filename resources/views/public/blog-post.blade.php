@extends('layouts.public')

@php
    $cleanName = \App\Support\NameCleaner::clean($user->name);
    $title = $post->title . ' — Blog ' . $cleanName;
    $description = $post->description;
@endphp

@section('content')
<nav class="text-sm text-ink-soft mb-6 font-mono" aria-label="Breadcrumb">
    <a href="{{ route('home') }}" class="hover:text-ice">Home</a> <span class="mx-1">/</span>
    <a href="{{ route('public.blog') }}" class="hover:text-ice">Blog</a> <span class="mx-1">/</span>
    <span class="text-ink">{{ $post->title }}</span>
</nav>

<article class="max-w-3xl mx-auto">
    <header class="mb-8">
        <p class="font-mono text-xs text-ink-soft mb-2">
            {{ \Carbon\Carbon::parse($post->published_at)->translatedFormat('d F Y') }}
        </p>
        <h1 class="text-3xl font-bold text-ink">{{ $post->title }}</h1>
        <p class="text-ink-soft mt-3 text-lg leading-relaxed">{{ $post->description }}</p>
    </header>

    <div class="bento-card overflow-hidden mb-8">
        <div class="aspect-[3/2] bg-frost">
            <img src="{{ asset('storage/blogs/' . $post->image) }}"
                 alt="{{ $post->title }}"
                 width="800" height="533"
                 class="w-full h-full object-cover">
        </div>
    </div>

    {{-- Rich text content — SAFELY sanitized via HtmlSanitizer::clean --}}
    <div class="prose prose-slate max-w-none text-ink leading-relaxed space-y-4">
        {!! \App\Support\HtmlSanitizer::clean($post->content) !!}
    </div>

    <div class="mt-10 border-t border-line pt-6">
        <a href="{{ route('public.blog') }}" class="btn btn-secondary">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Semua Artikel
        </a>
    </div>
</article>
@endsection
