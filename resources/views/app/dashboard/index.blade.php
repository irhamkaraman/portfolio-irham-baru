@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    @php $cleanName = \App\Support\NameCleaner::clean(auth()->user()->name ?? ''); @endphp

    {{-- Welcome --}}
    <div class="bento-card p-6 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="section-label">Selamat datang kembali</p>
                <h2 class="text-2xl font-bold text-ink mt-1">{{ $cleanName }} 👋</h2>
                <p class="text-sm text-ink-soft mt-1">Kelola seluruh konten portfolio dari satu tempat.</p>
            </div>
            <a href="{{ route('home') }}" target="_blank" class="btn btn-ghost">
                <i data-lucide="external-link" class="w-4 h-4"></i> Lihat Situs
            </a>
        </div>
    </div>

    {{-- Stats grid --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        @foreach ([
            ['label' => 'Portfolio', 'count' => $stats['portfolios'], 'icon' => 'folder-kanban', 'route' => route('portfolio'), 'tone' => 'ice'],
            ['label' => 'Blog', 'count' => $stats['blogs'], 'icon' => 'newspaper', 'route' => route('blog'), 'tone' => 'ice'],
            ['label' => 'Pesan Masuk', 'count' => $stats['contacts'], 'icon' => 'inbox', 'route' => route('contact'), 'tone' => 'ice'],
            ['label' => 'Skill', 'count' => $stats['skills'], 'icon' => 'zap', 'route' => route('skills'), 'tone' => 'ice'],
            ['label' => 'Service', 'count' => $stats['services'], 'icon' => 'sparkles', 'route' => route('services'), 'tone' => 'ice'],
        ] as $stat)
            <a href="{{ $stat['route'] }}" class="bento-card p-5 hover:border-line-strong transition-colors group">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-ice/10 text-ice mb-3">
                    <i data-lucide="{{ $stat['icon'] }}" class="w-4 h-4"></i>
                </span>
                <p class="text-2xl font-bold text-ink group-hover:text-ice transition-colors">{{ $stat['count'] }}</p>
                <p class="text-sm text-ink-soft mt-0.5">{{ $stat['label'] }}</p>
            </a>
        @endforeach
    </div>

    {{-- Quick actions --}}
    <div class="bento-card p-6">
        <h3 class="text-base font-semibold text-ink mb-4">Aksi Cepat</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            <a href="{{ route('portfolio.add') }}" class="flex items-center gap-3 p-3 rounded-xl border border-line hover:border-ice/30 hover:bg-frost transition-colors">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-ice/10 text-ice"><i data-lucide="plus" class="w-4 h-4"></i></span>
                <span class="text-sm font-medium text-ink">Tambah Portfolio</span>
            </a>
            <a href="{{ route('blog.add') }}" class="flex items-center gap-3 p-3 rounded-xl border border-line hover:border-ice/30 hover:bg-frost transition-colors">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-ice/10 text-ice"><i data-lucide="plus" class="w-4 h-4"></i></span>
                <span class="text-sm font-medium text-ink">Tambah Blog</span>
            </a>
            <a href="{{ route('team.add') }}" class="flex items-center gap-3 p-3 rounded-xl border border-line hover:border-ice/30 hover:bg-frost transition-colors">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-ice/10 text-ice"><i data-lucide="user-plus" class="w-4 h-4"></i></span>
                <span class="text-sm font-medium text-ink">Tambah Anggota Tim</span>
            </a>
        </div>
    </div>
@endsection
