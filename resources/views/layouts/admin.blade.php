<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Admin: noindex, nofollow, noarchive, nosnippet (proteksi SEO/GEO) --}}
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
    <title>@yield('title', 'Admin') — Lazuardi Irham Karaman</title>
    <meta name="color-scheme" content="light dark">

    {{-- Fonts: Plus Jakarta Sans + JetBrains Mono --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased bg-canvas text-ink" x-data="{ sidebarOpen: false }">
    <a href="#admin-main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-card focus:px-4 focus:py-2 focus:rounded-xl focus:border focus:border-line-strong">
        Lewati ke konten
    </a>

    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="fixed lg:sticky top-0 z-40 h-screen w-64 shrink-0 bg-card border-r border-line flex-col
                      {{ $sidebarOpen ?? false ? 'flex' : 'hidden' }} lg:flex"
               :class="sidebarOpen ? 'flex' : 'hidden'">
            <div class="flex items-center gap-2 px-5 h-16 border-b border-line">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-ice text-white">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                </span>
                <span class="font-bold text-ink">Admin<span class="text-ice">.</span></span>
                <button class="ml-auto lg:hidden p-1.5 rounded-lg text-ink-soft hover:bg-frost" @click="sidebarOpen = false" aria-label="Tutup sidebar">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto" aria-label="Navigasi admin">
                <a href="{{ route('dashboard') }}" class="admin-nav {{ request()->routeIs('dashboard') ? 'admin-nav--active' : '' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Dashboard
                </a>
                <a href="{{ route('portfolio') }}" class="admin-nav {{ request()->routeIs('portfolio*', 'category*') ? 'admin-nav--active' : '' }}">
                    <i data-lucide="folder-kanban" class="w-4 h-4"></i> Portfolio
                </a>
                <a href="{{ route('blog') }}" class="admin-nav {{ request()->routeIs('blog*') ? 'admin-nav--active' : '' }}">
                    <i data-lucide="newspaper" class="w-4 h-4"></i> Blog
                </a>
                <a href="{{ route('about') }}" class="admin-nav {{ request()->routeIs('about*', 'services*', 'team*', 'tech-images*') ? 'admin-nav--active' : '' }}">
                    <i data-lucide="user-round" class="w-4 h-4"></i> Profil &amp; Tim
                </a>
                <a href="{{ route('education') }}" class="admin-nav {{ request()->routeIs('education*', 'experience*', 'skills*') ? 'admin-nav--active' : '' }}">
                    <i data-lucide="graduation-cap" class="w-4 h-4"></i> Resume
                </a>
                <a href="{{ route('contact') }}" class="admin-nav {{ request()->routeIs('contact*') ? 'admin-nav--active' : '' }}">
                    <i data-lucide="inbox" class="w-4 h-4"></i> Pesan Masuk
                </a>
            </nav>

            <div class="px-3 py-4 border-t border-line">
                <a href="{{ route('home') }}" class="admin-nav">
                    <i data-lucide="globe" class="w-4 h-4"></i> Lihat Situs
                </a>
                <a href="{{ route('logout') }}" class="admin-nav admin-nav--danger mt-1">
                    <i data-lucide="log-out" class="w-4 h-4"></i> Keluar
                </a>
            </div>
        </aside>

        {{-- Main --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="sticky top-0 z-30 h-16 bg-card/80 backdrop-blur-sm border-b border-line flex items-center justify-between px-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <button class="lg:hidden p-2 rounded-lg border border-line text-ink-soft" @click="sidebarOpen = !sidebarOpen" aria-label="Buka sidebar">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <h1 class="text-base font-semibold text-ink">@yield('title', 'Admin')</h1>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="toggleTheme()" class="p-2 rounded-lg border border-line text-ink-soft hover:text-ink hover:border-line-strong transition-colors" aria-label="Ganti tema">
                        <i data-lucide="moon" class="w-4 h-4"></i>
                    </button>
                </div>
            </header>

            {{-- Flash notifications --}}
            @if (session('success') || session('error'))
                <div class="px-4 sm:px-6 pt-4">
                    @if (session('success'))
                        <div class="px-4 py-3 rounded-xl bg-ice-tint border border-ice/30 text-ice-dark text-sm" role="status">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif
                </div>
            @endif

            <main id="admin-main" class="flex-1 px-4 sm:px-6 py-6">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:initialized', function () {
            if (window.mountIcons) window.mountIcons();
        });
    </script>
</body>
</html>
