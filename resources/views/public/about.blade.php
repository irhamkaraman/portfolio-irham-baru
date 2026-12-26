@extends('layouts.public')

@php
    $cleanName = \App\Support\NameCleaner::clean($user->name);
    $title = 'Tentang — ' . $cleanName;
    $description = 'Profil lengkap ' . $cleanName . ': riwayat pendidikan, pengalaman kerja, keahlian, dan tim.';
@endphp

@section('content')
<nav class="text-sm text-ink-soft mb-6 font-mono" aria-label="Breadcrumb">
    <a href="{{ route('home') }}" class="hover:text-ice">Home</a> <span class="mx-1">/</span>
    <span class="text-ink">Tentang</span>
</nav>

{{-- About hero --}}
<section class="bento-grid mb-10" aria-labelledby="about-heading">
    <div class="bento-card bento-card--accent p-6 md:col-span-4 reveal">
        <img src="{{ asset('storage/avatar/' . $user->avatar) }}"
             alt="Foto profil {{ $cleanName }}"
             width="160" height="160"
             class="w-40 h-40 rounded-2xl object-cover border border-line-strong">
        <h1 id="about-heading" class="text-2xl font-bold text-ink mt-4">{{ $cleanName }}</h1>
        <p class="text-sm text-ink-soft mt-1">Web Developer · {{ $user->address }}</p>
        <div class="mt-4 flex flex-wrap gap-2">
            @if ($user->github)
                <a href="{{ $user->github }}" target="_blank" rel="noopener noreferrer" class="tag hover:border-ice hover:text-ice-dark transition-colors flex items-center gap-1">
                    <i data-lucide="github" class="w-3 h-3"></i> GitHub
                </a>
            @endif
            @if ($user->linkedin)
                <a href="{{ $user->linkedin }}" target="_blank" rel="noopener noreferrer" class="tag hover:border-ice hover:text-ice-dark transition-colors flex items-center gap-1">
                    <i data-lucide="linkedin" class="w-3 h-3"></i> LinkedIn
                </a>
            @endif
            @if ($user->instagram)
                <a href="{{ $user->instagram }}" target="_blank" rel="noopener noreferrer" class="tag hover:border-ice hover:text-ice-dark transition-colors flex items-center gap-1">
                    <i data-lucide="instagram" class="w-3 h-3"></i> Instagram
                </a>
            @endif
        </div>
    </div>

    <div class="bento-card p-6 md:col-span-8 reveal">
        <p class="section-label mb-3">Tentang Saya</p>
        <div class="prose prose-slate max-w-none text-ink-soft leading-relaxed">
            {!! \App\Support\HtmlSanitizer::clean($user->about) !!}
        </div>
    </div>
</section>

{{-- Skills --}}
<section class="mb-10" aria-labelledby="about-skills-heading">
    <h2 id="about-skills-heading" class="text-xl font-bold text-ink mb-6">Keahlian</h2>
    <div class="bento-grid">
        @forelse ($skills as $skill)
            <div class="bento-card p-5 md:col-span-3 reveal">
                <div class="flex items-center justify-between">
                    <span class="font-medium text-ink text-sm">{{ $skill->title }}</span>
                    <span class="font-mono text-xs text-ice">{{ $skill->range }}%</span>
                </div>
                <div class="mt-2 h-1.5 rounded-full bg-frost overflow-hidden">
                    <div class="h-full rounded-full bg-ice" style="width: {{ min(100, (int) $skill->range) }}%"></div>
                </div>
            </div>
        @empty
            <div class="bento-card p-6 md:col-span-12 text-center text-ink-soft">Belum ada keahlian.</div>
        @endforelse
    </div>
</section>

{{-- Timeline: Education + Experience --}}
<section class="mb-10" aria-labelledby="timeline-heading">
    <h2 id="timeline-heading" class="text-xl font-bold text-ink mb-6">Riwayat</h2>
    <div class="grid md:grid-cols-2 gap-6">
        {{-- Education --}}
        <div>
            <p class="section-label mb-4">Pendidikan</p>
            <div class="space-y-4">
                @forelse ($educations as $edu)
                    <div class="bento-card p-5 reveal">
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="font-semibold text-ink">{{ $edu->school }}</h3>
                            <span class="tag tag--accent shrink-0">{{ $edu->start_date }} — {{ $edu->end_date }}</span>
                        </div>
                        <p class="text-sm text-ink-soft mt-2 leading-relaxed">{{ $edu->description }}</p>
                    </div>
                @empty
                    <div class="bento-card p-5 text-sm text-ink-soft">Belum ada data pendidikan.</div>
                @endforelse
            </div>
        </div>
        {{-- Experience --}}
        <div>
            <p class="section-label mb-4">Pengalaman</p>
            <div class="space-y-4">
                @forelse ($experiences as $exp)
                    <div class="bento-card p-5 reveal">
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="font-semibold text-ink">{{ $exp->title }}</h3>
                            <span class="tag tag--accent shrink-0">{{ $exp->start_date }} — {{ $exp->end_date }}</span>
                        </div>
                        <p class="text-sm text-ink-soft mt-2 leading-relaxed">{{ $exp->description }}</p>
                    </div>
                @empty
                    <div class="bento-card p-5 text-sm text-ink-soft">Belum ada data pengalaman.</div>
                @endforelse
            </div>
        </div>
    </div>
</section>

{{-- Teams --}}
<section class="mb-10" aria-labelledby="teams-heading">
    <h2 id="teams-heading" class="text-xl font-bold text-ink mb-6">Tim</h2>
    <div class="bento-grid">
        @forelse ($teams as $team)
            <div class="bento-card p-6 text-center md:col-span-3 reveal">
                <img src="{{ asset('storage/teams/' . $team->avatar) }}"
                     alt="{{ $team->name }}"
                     width="96" height="96" loading="lazy"
                     class="w-24 h-24 rounded-2xl object-cover border border-line-strong mx-auto">
                <h3 class="font-semibold text-ink mt-3">{{ $team->name }}</h3>
                <p class="text-sm text-ink-soft mt-1">{{ $team->description }}</p>
            </div>
        @empty
            <div class="bento-card p-6 md:col-span-12 text-center text-ink-soft">Belum ada anggota tim.</div>
        @endforelse
    </div>
</section>
@endsection
