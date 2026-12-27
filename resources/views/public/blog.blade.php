@extends('layouts.public')

@php
    $cleanName = \App\Support\NameCleaner::clean($user->name);
    $title = 'Blog — ' . $cleanName;
    $description = 'Artikel dan tulisan ' . $cleanName . ' seputar web development, Laravel, dan teknologi.';
@endphp

@section('content')
{{-- Blog header --}}
<section class="max-w-6xl mx-auto px-4 sm:px-6 pt-20 md:pt-28 pb-16">
    <p class="eyebrow mb-4">Journal</p>
    <h1 data-cursor="blend" class="font-display text-[clamp(40px,6vw,88px)] leading-[0.95] text-foreground">Blog</h1>
    <p class="text-muted-foreground mt-6 max-w-xl text-lg">Artikel &amp; tulisan seputar pengembangan web.</p>
</section>

{{-- Blog list — editorial minimal --}}
<section class="max-w-6xl mx-auto px-4 sm:px-6 pb-24 md:pb-32">
    <div class="space-y-0">
        @forelse ($blogs as $post)
            <a href="{{ route('public.blog-post', $post) }}" class="row-link group flex flex-col md:flex-row md:items-center justify-between gap-4 border-t border-line py-8 reveal-editorial">
                <div class="row-text transition-transform">
                    <h2 data-cursor="blend" class="font-display text-xl md:text-2xl text-foreground group-hover:text-primary transition-colors">{{ $post->title }}</h2>
                    <p class="text-muted-foreground mt-2 line-clamp-2 max-w-2xl">{{ $post->description }}</p>
                </div>
                <div class="flex items-center gap-6 shrink-0">
                    <span class="eyebrow !tracking-[0.14em] text-muted-foreground">
                        {{ \Carbon\Carbon::parse($post->published_at)->translatedFormat('d M Y') }}
                    </span>
                    <i data-lucide="arrow-up-right" class="row-arrow w-5 h-5 text-primary"></i>
                </div>
            </a>
        @empty
            <p class="text-muted-foreground border-t border-line pt-8">Belum ada artikel.</p>
        @endforelse
    </div>
</section>
@endsection
