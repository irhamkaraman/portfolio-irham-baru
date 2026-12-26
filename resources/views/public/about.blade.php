@extends('layouts.public')

@php
    $cleanName = \App\Support\NameCleaner::clean($user->name);
    $title = 'Tentang — ' . $cleanName;
    $description = 'Profil lengkap ' . $cleanName . ': riwayat pendidikan, pengalaman kerja, keahlian, dan tim.';
@endphp

@section('content')
{{-- About hero --}}
<section class="max-w-6xl mx-auto px-4 sm:px-6 pt-20 md:pt-28 pb-16" aria-labelledby="about-heading">
    <div class="grid md:grid-cols-2 gap-12 items-center">
        <div class="reveal-editorial is-visible">
            <div class="aspect-[4/5] overflow-hidden rounded-2xl border border-line bg-card">
                <img src="{{ asset('storage/avatar/' . $user->avatar) }}"
                     alt="Foto {{ $cleanName }}"
                     width="800" height="1000"
                     class="w-full h-full object-cover">
            </div>
        </div>
        <div class="reveal-editorial is-visible">
            <p class="eyebrow mb-4">About me</p>
            <h1 id="about-heading" class="font-display text-[clamp(36px,5vw,64px)] leading-[0.95] text-foreground">{{ $cleanName }}</h1>
            <p class="eyebrow !tracking-[0.14em] text-muted-foreground mt-4">Web Developer · {{ $user->address }}</p>
            <div class="prose-editorial text-muted-foreground mt-8">
                {!! \App\Support\HtmlSanitizer::clean($user->about) !!}
            </div>
            <div class="flex flex-wrap gap-3 mt-8">
                @if ($user->github)
                    <a href="{{ $user->github }}" target="_blank" rel="noopener noreferrer" class="btn-black !py-2.5 !px-5 !text-xs flex items-center gap-2">
                        <i data-lucide="github" class="w-4 h-4"></i> GitHub
                    </a>
                @endif
                @if ($user->linkedin)
                    <a href="{{ $user->linkedin }}" target="_blank" rel="noopener noreferrer" class="btn-black !py-2.5 !px-5 !text-xs flex items-center gap-2">
                        <i data-lucide="linkedin" class="w-4 h-4"></i> LinkedIn
                    </a>
                @endif
                @if ($user->instagram)
                    <a href="{{ $user->instagram }}" target="_blank" rel="noopener noreferrer" class="btn-black !py-2.5 !px-5 !text-xs flex items-center gap-2">
                        <i data-lucide="instagram" class="w-4 h-4"></i> Instagram
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- Skills — coral thin bars --}}
<section class="border-t border-line py-20 md:py-24" aria-labelledby="about-skills-heading">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <h2 id="about-skills-heading" class="font-display text-[clamp(30px,4vw,48px)] text-foreground mb-12">Skills</h2>
        <div class="grid md:grid-cols-2 gap-x-12 gap-y-8">
            @forelse ($skills as $skill)
                <div class="reveal-editorial">
                    <div class="flex items-center justify-between mb-3">
                        <span class="font-display text-base text-foreground">{{ $skill->title }}</span>
                        <span class="eyebrow !tracking-[0.14em] text-primary">{{ $skill->range }}%</span>
                    </div>
                    <div class="h-[3px] rounded-full bg-border overflow-hidden">
                        <div class="h-full rounded-full bg-primary" style="width: {{ min(100, (int) $skill->range) }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-muted-foreground">Belum ada keahlian.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- Timeline: Education + Experience --}}
<section class="border-t border-line py-20 md:py-24" aria-labelledby="timeline-heading">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <h2 id="timeline-heading" class="font-display text-[clamp(30px,4vw,48px)] text-foreground mb-12">Resume</h2>
        <div class="grid md:grid-cols-2 gap-12">
            {{-- Education --}}
            <div>
                <p class="eyebrow mb-8">Education</p>
                <div class="space-y-0">
                    @forelse ($educations as $edu)
                        <div class="border-t border-line py-7 reveal-editorial">
                            <div class="flex items-center justify-between gap-4">
                                <h3 class="font-display text-lg text-foreground">{{ $edu->school }}</h3>
                                <span class="eyebrow !tracking-[0.14em] text-primary shrink-0">{{ $edu->start_date }} — {{ $edu->end_date }}</span>
                            </div>
                            <p class="text-muted-foreground mt-2 leading-relaxed">{{ $edu->description }}</p>
                        </div>
                    @empty
                        <p class="text-muted-foreground border-t border-line pt-8">Belum ada data pendidikan.</p>
                    @endforelse
                </div>
            </div>
            {{-- Experience --}}
            <div>
                <p class="eyebrow mb-8">Experience</p>
                <div class="space-y-0">
                    @forelse ($experiences as $exp)
                        <div class="border-t border-line py-7 reveal-editorial">
                            <div class="flex items-center justify-between gap-4">
                                <h3 class="font-display text-lg text-foreground">{{ $exp->title }}</h3>
                                <span class="eyebrow !tracking-[0.14em] text-primary shrink-0">{{ $exp->start_date }} — {{ $exp->end_date }}</span>
                            </div>
                            <p class="text-muted-foreground mt-2 leading-relaxed">{{ $exp->description }}</p>
                        </div>
                    @empty
                        <p class="text-muted-foreground border-t border-line pt-8">Belum ada data pengalaman.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Teams --}}
<section class="border-t border-line py-20 md:py-24" aria-labelledby="teams-heading">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <h2 id="teams-heading" class="font-display text-[clamp(30px,4vw,48px)] text-foreground mb-12">Team</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @forelse ($teams as $team)
                <div class="reveal-editorial text-center">
                    <div class="aspect-square overflow-hidden rounded-2xl border border-line bg-card mb-4">
                        <img src="{{ asset('storage/teams/' . $team->avatar) }}"
                             alt="{{ $team->name }}"
                             width="400" height="400" loading="lazy"
                             class="w-full h-full object-cover">
                    </div>
                    <h3 class="font-display text-base text-foreground">{{ $team->name }}</h3>
                    <p class="text-muted-foreground text-sm mt-1">{{ $team->description }}</p>
                </div>
            @empty
                <p class="text-muted-foreground">Belum ada anggota tim.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
