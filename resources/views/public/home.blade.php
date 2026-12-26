@extends('layouts.public')

@php
    $cleanName = \App\Support\NameCleaner::clean($user->name);
    $description = $cleanName . ' — web developer. Lihat proyek, keahlian, dan artikel terbaru.';
    $title = 'Portfolio — ' . $cleanName;
@endphp

@section('content')
{{-- Hero: profile + intro — measured, asymmetric --}}
<section class="bento-grid mb-8" aria-labelledby="hero-heading">
    {{-- Profile card (col-span 4) --}}
    <div class="bento-card bento-card--accent p-6 md:col-span-4 reveal">
        <div class="flex items-center gap-4">
            <img src="{{ asset('storage/avatar/' . $user->avatar) }}"
                 alt="Foto profil {{ $cleanName }}"
                 width="96" height="96"
                 class="w-24 h-24 rounded-2xl object-cover border border-line-strong">
            <div>
                <p class="section-label">Web Developer</p>
                <h1 id="hero-heading" class="text-2xl font-bold text-ink mt-1">{{ $cleanName }}</h1>
                <p class="text-sm text-ink-soft mt-1 flex items-center gap-1.5">
                    <i data-lucide="map-pin" class="w-3.5 h-3.5"></i> {{ $user->address }}
                </p>
            </div>
        </div>
        <div class="mt-5 flex flex-wrap gap-2">
            <span class="tag tag--accent flex items-center gap-1.5">
                <i data-lucide="circle-dot" class="w-3 h-3"></i> Tersedia untuk proyek
            </span>
            <a href="{{ route('public.contact') }}" class="tag hover:border-ice hover:text-ice-dark transition-colors">
                Hubungi saya
            </a>
        </div>
    </div>

    {{-- Intro + quick stats (col-span 8) --}}
    <div class="bento-card p-6 md:col-span-8 flex flex-col justify-between reveal">
        <div>
            <p class="section-label mb-2">Tentang singkat</p>
            <p class="text-ink-soft leading-relaxed line-clamp-3">
                {{ strip_tags($user->about) }}
            </p>
        </div>
        <div class="mt-6 grid grid-cols-3 gap-4 border-t border-line pt-5">
            <div>
                <p class="text-2xl font-bold text-ink font-mono">{{ $skills->count() }}</p>
                <p class="text-xs text-ink-soft mt-1">Keahlian</p>
            </div>
            <div>
                <p class="text-2xl font-bold text-ink font-mono">{{ $portfolios->count() }}</p>
                <p class="text-xs text-ink-soft mt-1">Proyek</p>
            </div>
            <div>
                <p class="text-2xl font-bold text-ink font-mono">{{ $blogs->count() }}</p>
                <p class="text-xs text-ink-soft mt-1">Artikel</p>
            </div>
        </div>
    </div>
</section>

{{-- Services --}}
<section class="mb-12" aria-labelledby="services-heading">
    <div class="flex items-center justify-between mb-6">
        <h2 id="services-heading" class="text-xl font-bold text-ink">Layanan</h2>
        <span class="section-label">{{ $services->count() }} item</span>
    </div>
    <div class="bento-grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
        @forelse ($services as $service)
            <div class="bento-card p-6 md:col-span-1 reveal">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-ice-tint mb-4 overflow-hidden">
                    <img src="{{ asset('storage/services/' . $service->icon) }}"
                         alt="{{ $service->title }}" width="40" height="40" loading="lazy"
                         class="w-8 h-8 object-contain">
                </span>
                <h3 class="font-semibold text-ink">{{ $service->title }}</h3>
                <p class="text-sm text-ink-soft mt-1.5 leading-relaxed">{{ $service->description }}</p>
            </div>
        @empty
            <div class="bento-card p-6 md:col-span-4 text-center text-ink-soft">Belum ada layanan.</div>
        @endforelse
    </div>
</section>

{{-- Skills + Tech stack --}}
<section class="mb-12" aria-labelledby="skills-heading">
    <div class="flex items-center justify-between mb-6">
        <h2 id="skills-heading" class="text-xl font-bold text-ink">Keahlian &amp; Teknologi</h2>
        <span class="section-label">hard skills</span>
    </div>
    <div class="bento-grid">
        <div class="bento-card p-6 md:col-span-6 reveal">
            <p class="section-label mb-4">Keahlian</p>
            <div class="space-y-3">
                @forelse ($skills as $skill)
                    <div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-medium text-ink">{{ $skill->title }}</span>
                            <span class="font-mono text-xs text-ink-soft">{{ $skill->range }}%</span>
                        </div>
                        <div class="mt-1.5 h-1.5 rounded-full bg-frost overflow-hidden">
                            <div class="h-full rounded-full bg-ice" style="width: {{ min(100, (int) $skill->range) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-ink-soft">Belum ada keahlian.</p>
                @endforelse
            </div>
        </div>

        <div class="bento-card p-6 md:col-span-6 reveal">
            <p class="section-label mb-4">Tech Stack</p>
            <div class="flex flex-wrap gap-3">
                @forelse ($technologies as $tech)
                    <a href="{{ $tech->url }}" target="_blank" rel="noopener noreferrer"
                       class="flex items-center gap-2 px-3 py-2 rounded-xl border border-line bg-frost hover:border-ice transition-colors"
                       title="{{ parse_url($tech->url, PHP_URL_HOST) }}">
                        <img src="{{ asset('storage/technologies/' . $tech->image) }}"
                             alt="{{ parse_url($tech->url, PHP_URL_HOST) }}"
                             width="24" height="24" loading="lazy"
                             class="w-6 h-6 object-contain">
                        <span class="font-mono text-xs text-ink-soft">{{ parse_url($tech->url, PHP_URL_HOST) }}</span>
                    </a>
                @empty
                    <p class="text-sm text-ink-soft">Belum ada teknologi.</p>
                @endforelse
            </div>
        </div>
    </div>
</section>

{{-- Featured projects --}}
<section class="mb-12" aria-labelledby="projects-heading">
    <div class="flex items-center justify-between mb-6">
        <h2 id="projects-heading" class="text-xl font-bold text-ink">Proyek Unggulan</h2>
        <a href="{{ route('public.projects') }}" class="text-sm font-medium text-ice hover:text-ice-dark flex items-center gap-1">
            Lihat semua <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
        </a>
    </div>
    <div class="bento-grid">
        @forelse ($portfolios->take(3) as $portfolio)
            <a href="{{ route('public.project', $portfolio) }}" class="bento-card overflow-hidden md:col-span-4 reveal group">
                <div class="aspect-[4/3] overflow-hidden bg-frost">
                    <img src="{{ asset('storage/portfolio/' . $portfolio->image) }}"
                         alt="{{ $portfolio->title }}"
                         width="400" height="300" loading="lazy"
                         class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300">
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold text-ink group-hover:text-ice transition-colors">{{ $portfolio->title }}</h3>
                        <i data-lucide="arrow-up-right" class="w-4 h-4 text-ink-soft"></i>
                    </div>
                    @if ($portfolio->category)
                        <span class="tag mt-2 inline-block">{{ $portfolio->category->name }}</span>
                    @endif
                </div>
            </a>
        @empty
            <div class="bento-card p-6 md:col-span-12 text-center text-ink-soft">Belum ada proyek.</div>
        @endforelse
    </div>
</section>

{{-- Latest blog --}}
<section class="mb-12" aria-labelledby="blog-heading">
    <div class="flex items-center justify-between mb-6">
        <h2 id="blog-heading" class="text-xl font-bold text-ink">Blog Terbaru</h2>
        <a href="{{ route('public.blog') }}" class="text-sm font-medium text-ice hover:text-ice-dark flex items-center gap-1">
            Semua artikel <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
        </a>
    </div>
    <div class="bento-grid">
        @forelse ($blogs->take(2) as $post)
            <a href="{{ route('public.blog-post', $post) }}" class="bento-card overflow-hidden md:col-span-6 reveal group">
                <div class="aspect-[3/2] overflow-hidden bg-frost">
                    <img src="{{ asset('storage/blogs/' . $post->image) }}"
                         alt="{{ $post->title }}"
                         width="400" height="267" loading="lazy"
                         class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-300">
                </div>
                <div class="p-5">
                    <p class="font-mono text-xs text-ink-soft mb-1">{{ \Carbon\Carbon::parse($post->published_at)->translatedFormat('d M Y') }}</p>
                    <h3 class="font-semibold text-ink group-hover:text-ice transition-colors">{{ $post->title }}</h3>
                    <p class="text-sm text-ink-soft mt-1.5 line-clamp-2">{{ $post->description }}</p>
                </div>
            </a>
        @empty
            <div class="bento-card p-6 md:col-span-12 text-center text-ink-soft">Belum ada artikel.</div>
        @endforelse
    </div>
</section>

{{-- CTA --}}
<section class="bento-card bento-card--accent p-8 text-center reveal" aria-labelledby="cta-heading">
    <h2 id="cta-heading" class="text-2xl font-bold text-ink">Mari bekerja sama</h2>
    <p class="text-ink-soft mt-2 max-w-md mx-auto">Punya proyek atau ingin berdiskusi? Saya terbuka untuk kolaborasi.</p>
    <a href="{{ route('public.contact') }}" class="btn btn-primary mt-6">
        <i data-lucide="mail" class="w-4 h-4"></i> Hubungi Saya
    </a>
</section>
@endsection
