@extends('layouts.public')

@php
    $cleanName = \App\Support\NameCleaner::clean($user->name);
    $title = 'Proyek — ' . $cleanName;
    $description = 'Katalog proyek ' . $cleanName . ': kumpulan karya web development dengan filter kategori.';
@endphp

@section('content')
<nav class="text-sm text-ink-soft mb-6 font-mono" aria-label="Breadcrumb">
    <a href="{{ route('home') }}" class="hover:text-ice">Home</a> <span class="mx-1">/</span>
    <span class="text-ink">Proyek</span>
</nav>

<header class="mb-8">
    <h1 class="text-3xl font-bold text-ink">Proyek</h1>
    <p class="text-ink-soft mt-2">Katalog karya &amp; studi kasus. Filter berdasarkan kategori.</p>
</header>

{{-- Category filter --}}
<div class="flex flex-wrap gap-2 mb-8" role="group" aria-label="Filter kategori">
    <a href="{{ route('public.projects') }}"
       class="tag {{ is_null($activeCategory) ? 'tag--accent' : 'hover:border-ice hover:text-ice-dark transition-colors' }}">
        Semua
    </a>
    @foreach ($categories as $cat)
        <a href="{{ route('public.projects', ['category' => $cat->slug]) }}"
           class="tag {{ $activeCategory === $cat->slug ? 'tag--accent' : 'hover:border-ice hover:text-ice-dark transition-colors' }}">
            {{ $cat->name }}
        </a>
    @endforeach
</div>

{{-- Projects grid --}}
<div class="bento-grid">
    @forelse ($portfolios as $portfolio)
        <a href="{{ route('public.project', $portfolio) }}" class="bento-card overflow-hidden md:col-span-4 reveal group">
            <div class="aspect-[4/3] overflow-hidden bg-frost">
                <img src="{{ asset('storage/portfolio/' . $portfolio->image) }}"
                     alt="{{ $portfolio->title }}"
                     width="400" height="300" loading="lazy"
                     class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300">
            </div>
            <div class="p-5">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold text-ink group-hover:text-ice transition-colors">{{ $portfolio->title }}</h2>
                    <i data-lucide="arrow-up-right" class="w-4 h-4 text-ink-soft"></i>
                </div>
                @if ($portfolio->category)
                    <span class="tag mt-2 inline-block">{{ $portfolio->category->name }}</span>
                @endif
            </div>
        </a>
    @empty
        <div class="bento-card p-8 md:col-span-12 text-center text-ink-soft">
            Tidak ada proyek di kategori ini.
        </div>
    @endforelse
</div>
@endsection
