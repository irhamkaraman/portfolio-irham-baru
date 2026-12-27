@extends('layouts.public')

@php
    $cleanName = \App\Support\NameCleaner::clean($user->name);
    $title = 'Proyek — ' . $cleanName;
    $description = 'Katalog proyek ' . $cleanName . ': kumpulan karya web development dengan filter kategori.';
@endphp

@section('content')
{{-- Projects header --}}
<section class="max-w-6xl mx-auto px-4 sm:px-6 pt-20 md:pt-28 pb-16">
    <p class="eyebrow mb-4">Portfolio</p>
    <h1 data-cursor="blend" class="font-display text-[clamp(40px,6vw,88px)] leading-[0.95] text-foreground">Projects</h1>
    <p class="text-muted-foreground mt-6 max-w-xl text-lg">Katalog karya &amp; studi kasus. Filter berdasarkan kategori.</p>
</section>

{{-- Category filter — pill minimalis --}}
<section class="max-w-6xl mx-auto px-4 sm:px-6 pb-16" aria-label="Filter kategori">
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('public.projects') }}"
           data-cursor="small" class="eyebrow !tracking-[0.14em] px-5 py-2.5 rounded-full border transition-colors {{ is_null($activeCategory) ? 'bg-primary text-primary-foreground border-primary' : 'border-line text-muted-foreground hover:text-foreground hover:border-primary' }}">
            All
        </a>
        @foreach ($categories as $cat)
            <a href="{{ route('public.projects', ['category' => $cat->slug]) }}"
               data-cursor="small" class="eyebrow !tracking-[0.14em] px-5 py-2.5 rounded-full border transition-colors {{ $activeCategory === $cat->slug ? 'bg-primary text-primary-foreground border-primary' : 'border-line text-muted-foreground hover:text-foreground hover:border-primary' }}">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>
</section>

{{-- Projects grid — 2 kolom --}}
<section class="max-w-6xl mx-auto px-4 sm:px-6 pb-24 md:pb-32">
    <div class="grid md:grid-cols-2 gap-8">
        @forelse ($portfolios as $portfolio)
            <a href="{{ route('public.project', $portfolio) }}" data-cursor="view" class="project-card group block reveal-editorial">
                <div class="aspect-[4/3] overflow-hidden bg-card rounded-2xl border border-line">
                    <img src="{{ asset('storage/portfolio/' . $portfolio->image) }}"
                         alt="{{ $portfolio->title }}"
                         width="800" height="600" loading="lazy"
                         class="w-full h-full object-cover">
                </div>
                <div class="flex items-center justify-between mt-5">
                    <h2 class="font-display text-lg md:text-xl text-foreground group-hover:text-primary transition-colors">{{ $portfolio->title }}</h2>
                    <i data-lucide="arrow-up-right" class="w-5 h-5 text-primary"></i>
                </div>
                @if ($portfolio->category)
                    <p class="eyebrow !tracking-[0.14em] text-muted-foreground mt-1">{{ $portfolio->category->name }}</p>
                @endif
            </a>
        @empty
            <p class="text-muted-foreground md:col-span-2">Tidak ada proyek di kategori ini.</p>
        @endforelse
    </div>
</section>
@endsection
