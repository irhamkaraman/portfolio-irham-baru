@extends('layouts.public')

@php
    $cleanName = \App\Support\NameCleaner::clean($user->name);
    $title = $post->title . ' — Blog ' . $cleanName;
    $description = $post->description;
@endphp

@section('content')
<article class="max-w-3xl mx-auto px-4 sm:px-6 pt-20 md:pt-28 pb-24 md:pb-32">
    {{-- Breadcrumb --}}
    <nav class="eyebrow !tracking-[0.14em] text-muted-foreground mb-10" aria-label="Breadcrumb">
        <a data-cursor="small" href="{{ route('home') }}" class="hover:text-primary">Home</a>
        <span class="mx-2">/</span>
        <a data-cursor="small" href="{{ route('public.blog') }}" class="hover:text-primary">Blog</a>
        <span class="mx-2">/</span>
        <span class="text-primary">{{ \Illuminate\Support\Str::limit($post->title, 30) }}</span>
    </nav>

    <header class="mb-12">
        <p class="eyebrow !tracking-[0.14em] text-muted-foreground mb-5">
            {{ \Carbon\Carbon::parse($post->published_at)->translatedFormat('d F Y') }}
        </p>
        <h1 data-cursor="blend" class="font-display text-[clamp(30px,5vw,56px)] leading-[1.05] text-foreground">{{ $post->title }}</h1>
        <p class="text-muted-foreground mt-6 text-lg leading-relaxed">{{ $post->description }}</p>
    </header>

    <div class="aspect-[3/2] overflow-hidden rounded-2xl border border-line bg-card mb-14">
        <img src="{{ asset('storage/blogs/' . $post->image) }}"
             alt="{{ $post->title }}"
             width="1200" height="800"
             class="w-full h-full object-cover">
    </div>

    {{-- Rich text content — SAFELY sanitized via HtmlSanitizer::clean --}}
    <div class="prose-editorial text-foreground">
        {!! \App\Support\HtmlSanitizer::clean($post->content) !!}
    </div>

    <div class="mt-16 border-t border-line pt-10">
        <a href="{{ route('public.blog') }}" data-magnetic class="btn-black">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> All Articles
        </a>
    </div>
</article>
@endsection
