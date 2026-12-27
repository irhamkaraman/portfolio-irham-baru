@extends('layouts.public')

@php
    $cleanName = \App\Support\NameCleaner::clean($user->name);
    // Nama split jadi 2 kata untuk overlap (IRHAM / KARAMAN)
    $nameParts = preg_split('/\s+/u', $cleanName);
    $nameFirst = $nameParts[0] ?? 'IRHAM';
    $nameLast = $nameParts[1] ?? 'KARAMAN';
    $title = $cleanName . ' — Web Developer · Full-Stack Engineer';
    $description = $cleanName . ' — web developer & full-stack engineer. Lihat proyek unggulan, keahlian, dan artikel terbaru.';
    // Angka dinamis dari DB
    $expYears = $experiences->count() > 0
        ? max(1, \Carbon\Carbon::parse($experiences->first()->start_date)->diffInYears(now()) + 1)
        : 1;
@endphp

@section('content')

{{-- 1. HERO — Name & Portrait overlap --}}
<section class="relative min-h-screen flex flex-col justify-center overflow-hidden px-4 sm:px-6" aria-labelledby="hero-heading">
    <div class="max-w-6xl mx-auto w-full">
        {{-- Eyebrow --}}
        <p class="eyebrow reveal-editorial is-visible">Web Developer · Full-Stack Engineer</p>

        {{-- Name first line — behind portrait (z-0) --}}
        <div class="hero-name-layer mt-6">
            <span data-cursor="blend" class="hero-name reveal-name"><span>{{ $nameFirst }}</span></span>
        </div>

        {{-- Portrait — center, overlaps name (z-10) --}}
        <div class="hero-portrait-layer flex justify-center -my-[6vw] md:-my-[8vw]">
            <img src="{{ asset('assets/images/hero-portrait.webp') }}"
                 onerror="this.onerror=null;this.src='{{ asset('assets/images/hero-portrait.jpeg') }}'"
                 alt="Potret {{ $cleanName }}"
                 width="800" height="1001"
                 fetchpriority="high"
                 class="reveal-portrait hero-portrait w-[min(72vw,520px)] md:w-[min(40vw,540px)] max-h-[60svh] object-top object-contain select-none">
        </div>

        {{-- Name second line — in front of portrait (z-20) --}}
        <div class="hero-name-front flex justify-end -mt-[6vw] md:-mt-[8vw]">
            <span data-cursor="blend" class="hero-name reveal-name" style="animation-delay:0.15s"><span>{{ $nameLast }}</span></span>
        </div>

        {{-- Positioning statement from $user->about (first line, sanitized) --}}
        <div class="mt-10 max-w-xl">
            <p class="text-muted-foreground text-base md:text-lg leading-relaxed">
                {{ \Illuminate\Support\Str::limit(strip_tags($user->about), 140) }}
            </p>
            <a href="{{ route('public.contact') }}" data-magnetic class="btn-coral mt-8">
                Let's talk <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
    </div>
</section>

{{-- 2. LOGO MARQUEE — infinite, from $technologies --}}
<section class="border-y border-line py-6 overflow-hidden" aria-label="Teknologi yang dikuasai">
    <div class="marquee-track">
        @forelse ($technologies as $tech)
            <a href="{{ $tech->url }}" target="_blank" rel="noopener noreferrer"
               class="marquee-item flex items-center gap-3 shrink-0" title="{{ parse_url($tech->url, PHP_URL_HOST) }}">
                <img src="{{ asset('storage/technologies/' . $tech->image) }}"
                     alt="{{ parse_url($tech->url, PHP_URL_HOST) }}"
                     width="28" height="28" loading="lazy"
                     class="w-7 h-7 object-contain">
                <span class="eyebrow !tracking-[0.14em] text-muted-foreground">{{ parse_url($tech->url, PHP_URL_HOST) }}</span>
            </a>
        @empty
            <span class="eyebrow text-muted-foreground">Teknologi akan segera tampil</span>
        @endforelse
    </div>
</section>

{{-- 3. SERVICES / WHAT I DO — grid bersih, index coral --}}
<section class="max-w-6xl mx-auto px-4 sm:px-6 py-24 md:py-32" aria-labelledby="services-heading">
    <div class="flex items-end justify-between mb-14">
        <h2 id="services-heading" data-cursor="blend" class="font-display text-[clamp(30px,4vw,56px)] leading-tight text-foreground">What I do</h2>
        <span class="eyebrow text-muted-foreground">{{ str_pad($services->count(), 2, '0', STR_PAD_LEFT) }}</span>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-14">
        @forelse ($services as $i => $service)
            <div class="reveal-editorial group border-t border-line pt-8">
                <div class="flex items-start justify-between">
                    <span class="eyebrow">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    @if ($service->icon && \Illuminate\Support\Str::endsWith($service->icon, ['.svg', '.png', '.jpg', '.jpeg', '.webp']))
                        <img src="{{ asset('storage/services/' . $service->icon) }}" alt="" width="32" height="32" loading="lazy" class="w-8 h-8 object-contain opacity-70">
                    @endif
                </div>
                <h3 class="font-display text-xl md:text-2xl text-foreground mt-6">{{ $service->title }}</h3>
                <p class="text-muted-foreground mt-3 leading-relaxed">{{ $service->description }}</p>
            </div>
        @empty
            <p class="text-muted-foreground">Belum ada layanan.</p>
        @endforelse
    </div>
</section>

{{-- 4. SELECTED WORK — grid 2 kolom, recent projects --}}
<section class="border-t border-line py-24 md:py-32" aria-labelledby="work-heading">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex items-end justify-between mb-14">
            <h2 id="work-heading" data-cursor="blend" class="font-display text-[clamp(30px,4vw,56px)] leading-tight text-foreground">Selected Work</h2>
            <a href="{{ route('public.projects') }}" data-cursor="small" data-magnetic class="eyebrow hover:text-primary transition-colors flex items-center gap-1">
                View all projects <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
        <div class="grid md:grid-cols-2 gap-8">
            @forelse ($portfolios->take(4) as $portfolio)
                <a href="{{ route('public.project', $portfolio) }}" data-cursor="view" class="project-card group block reveal-editorial">
                    <div class="aspect-[4/3] overflow-hidden bg-card rounded-2xl border border-line">
                        <img src="{{ asset('storage/portfolio/' . $portfolio->image) }}"
                             alt="{{ $portfolio->title }}"
                             width="800" height="600" loading="lazy"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="flex items-center justify-between mt-5">
                        <h3 class="font-display text-lg md:text-xl text-foreground group-hover:text-primary transition-colors">{{ $portfolio->title }}</h3>
                        <i data-lucide="arrow-up-right" class="w-5 h-5 text-primary"></i>
                    </div>
                    @if ($portfolio->category)
                        <p class="eyebrow !tracking-[0.14em] text-muted-foreground mt-1">{{ $portfolio->category->name }}</p>
                    @endif
                </a>
            @empty
                <p class="text-muted-foreground md:col-span-2">Belum ada proyek.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- 5. EXPERIENCE & RESUME ROWS --}}
<section class="border-t border-line py-24 md:py-32" aria-labelledby="experience-heading">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <h2 id="experience-heading" class="font-display text-[clamp(30px,4vw,56px)] leading-tight text-foreground mb-14" data-cursor="blend">Experience &amp; Resume</h2>
        <div class="space-y-0">
            @forelse ($experiences as $exp)
                <a href="{{ route('public.about') }}" class="row-link group flex items-center justify-between gap-6 border-t border-line py-8 reveal-editorial">
                    <div class="row-text transition-transform">
                        <h3 data-cursor="blend" class="font-display text-lg md:text-2xl text-foreground">{{ $exp->title }}</h3>
                        <p class="text-muted-foreground mt-2 line-clamp-2 max-w-xl">{{ $exp->description }}</p>
                    </div>
                    <div class="flex items-center gap-6 shrink-0">
                        <span class="eyebrow !tracking-[0.14em] text-muted-foreground">{{ $exp->start_date }} — {{ $exp->end_date }}</span>
                        <i data-lucide="arrow-up-right" class="row-arrow w-5 h-5 text-primary"></i>
                    </div>
                </a>
            @empty
                <p class="text-muted-foreground border-t border-line pt-8">Belum ada pengalaman.</p>
            @endforelse
        </div>
        <div class="mt-8">
            <a href="{{ route('public.about') }}" class="eyebrow hover:text-primary transition-colors flex items-center gap-1" data-cursor="small">
                Full resume <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
    </div>
</section>

{{-- 6. SELECTED WRITING — editorial minimal, no big thumbs --}}
<section class="border-t border-line py-24 md:py-32" aria-labelledby="writing-heading">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex items-end justify-between mb-14">
            <h2 id="writing-heading" data-cursor="blend" class="font-display text-[clamp(30px,4vw,56px)] leading-tight text-foreground">Selected Writing</h2>
            <a href="{{ route('public.blog') }}" data-cursor="small" class="eyebrow hover:text-primary transition-colors flex items-center gap-1">
                All articles <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
        <div class="space-y-0">
            @forelse ($blogs->take(4) as $post)
                <a href="{{ route('public.blog-post', $post) }}" class="row-link group flex items-center justify-between gap-6 border-t border-line py-7 reveal-editorial">
                    <div class="row-text transition-transform">
                        <h3 data-cursor="blend" class="font-display text-lg md:text-xl text-foreground">{{ $post->title }}</h3>
                        <p class="text-muted-foreground mt-1.5 line-clamp-1 max-w-xl">{{ $post->description }}</p>
                    </div>
                    <div class="flex items-center gap-6 shrink-0">
                        <span class="eyebrow !tracking-[0.14em] text-muted-foreground">
                            {{ \Carbon\Carbon::parse($post->published_at)->translatedFormat('Y') }}
                        </span>
                        <i data-lucide="arrow-up-right" class="row-arrow w-5 h-5 text-primary"></i>
                    </div>
                </a>
            @empty
                <p class="text-muted-foreground border-t border-line pt-8">Belum ada artikel.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- 7. NUMBERS — 4 besar coral, dinamis dari DB --}}
<section class="border-t border-line py-20 md:py-24" aria-label="Statistik">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 grid grid-cols-2 md:grid-cols-4 gap-y-12">
        <div class="reveal-editorial">
            <p class="font-display text-[clamp(40px,6vw,72px)] leading-none text-primary">{{ str_pad($portfolios->count(), 2, '0', STR_PAD_LEFT) }}</p>
            <p class="eyebrow !tracking-[0.14em] text-muted-foreground mt-3">Projects</p>
        </div>
        <div class="reveal-editorial">
            <p class="font-display text-[clamp(40px,6vw,72px)] leading-none text-primary">{{ str_pad($skills->count(), 2, '0', STR_PAD_LEFT) }}</p>
            <p class="eyebrow !tracking-[0.14em] text-muted-foreground mt-3">Skills</p>
        </div>
        <div class="reveal-editorial">
            <p class="font-display text-[clamp(40px,6vw,72px)] leading-none text-primary">{{ str_pad($blogs->count(), 2, '0', STR_PAD_LEFT) }}</p>
            <p class="eyebrow !tracking-[0.14em] text-muted-foreground mt-3">Articles</p>
        </div>
        <div class="reveal-editorial">
            <p class="font-display text-[clamp(40px,6vw,72px)] leading-none text-primary">{{ str_pad($expYears, 2, '0', STR_PAD_LEFT) }}</p>
            <p class="eyebrow !tracking-[0.14em] text-muted-foreground mt-3">Years</p>
        </div>
    </div>
</section>

{{-- 8. BIO / ABOUT — 2 kolom --}}
<section class="border-t border-line py-24 md:py-32" aria-labelledby="bio-heading">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 grid md:grid-cols-2 gap-12 items-center">
        <div class="reveal-editorial">
            <div class="aspect-[4/5] overflow-hidden rounded-2xl border border-line bg-card">
                <img src="{{ asset('storage/avatar/' . $user->avatar) }}"
                     alt="Foto {{ $cleanName }}"
                     width="800" height="1000" loading="lazy"
                     class="w-full h-full object-cover">
            </div>
        </div>
        <div class="reveal-editorial">
            <p class="eyebrow mb-4">About</p>
            <h2 id="bio-heading" data-cursor="blend" class="font-display text-[clamp(30px,4vw,48px)] leading-tight text-foreground mb-6">A bit about me</h2>
            <div class="prose-editorial text-muted-foreground">
                {!! \App\Support\HtmlSanitizer::clean($user->about) !!}
            </div>
            <a href="{{ route('public.about') }}" class="eyebrow hover:text-primary transition-colors flex items-center gap-1" data-cursor="small">
                More about me <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
    </div>
</section>

{{-- 9. CTA / CONTACT BAND — full-bleed coral --}}
<section class="bg-primary text-primary-foreground py-24 md:py-32" aria-labelledby="cta-heading">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <p class="eyebrow !text-primary-foreground/80 mb-6">Get in touch</p>
        <h2 id="cta-heading" class="font-display text-[clamp(36px,6vw,96px)] leading-[0.95] tracking-tight text-primary-foreground" data-cursor="blend">
            Let's build<br>something sharp.
        </h2>
        <div class="mt-12 flex flex-wrap items-center gap-6">
            <a href="{{ route('public.contact') }}" data-magnetic class="btn-black !text-sm">
                Start a project <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
            <a href="mailto:{{ $user->email }}" class="eyebrow !text-primary-foreground hover:underline">
                {{ $user->email }}
            </a>
        </div>
    </div>
</section>

@endsection
