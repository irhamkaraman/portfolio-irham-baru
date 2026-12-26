@extends('layouts.public')

@php
    $cleanName = \App\Support\NameCleaner::clean($user->name);
    $title = 'Blog — ' . $cleanName;
    $description = 'Artikel dan tulisan ' . $cleanName . ' seputar web development, Laravel, dan teknologi.';
@endphp

@section('content')
<nav class="text-sm text-ink-soft mb-6 font-mono" aria-label="Breadcrumb">
    <a href="{{ route('home') }}" class="hover:text-ice">Home</a> <span class="mx-1">/</span>
    <span class="text-ink">Blog</span>
</nav>

<header class="mb-8">
    <h1 class="text-3xl font-bold text-ink">Blog</h1>
    <p class="text-ink-soft mt-2">Artikel &amp; tulisan seputar pengembangan web.</p>
</header>

<div class="bento-grid">
    @forelse ($blogs as $post)
        <a href="{{ route('public.blog-post', $post) }}" class="bento-card overflow-hidden md:col-span-6 reveal group">
            <div class="aspect-[3/2] overflow-hidden bg-frost">
                <img src="{{ asset('storage/blogs/' . $post->image) }}"
                     alt="{{ $post->title }}"
                     width="400" height="267" loading="lazy"
                     class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300">
            </div>
            <div class="p-5">
                <p class="font-mono text-xs text-ink-soft mb-1">
                    {{ \Carbon\Carbon::parse($post->published_at)->translatedFormat('d M Y') }}
                </p>
                <h2 class="font-semibold text-ink group-hover:text-ice transition-colors text-lg">{{ $post->title }}</h2>
                <p class="text-sm text-ink-soft mt-1.5 line-clamp-2">{{ $post->description }}</p>
            </div>
        </a>
    @empty
        <div class="bento-card p-8 md:col-span-12 text-center text-ink-soft">
            Belum ada artikel.
        </div>
    @endforelse
</div>
@endsection
