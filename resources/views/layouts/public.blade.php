<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @include('components.seo')

    {{-- Fonts: Plus Jakarta Sans (headings+body) + JetBrains Mono (tag/stack/year) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="shortcut icon" href="{{ asset('storage/favicon/' . ($user->favicon ?? '')) }}" type="image/x-icon">

    {{-- Vite built assets (Tailwind + app.js) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased" data-snow="on">
    {{-- Ultra-thin snow accent (auto-off on reduced-motion via CSS) --}}
    <div class="snow-layer" aria-hidden="true"></div>

    {{-- Skip link for a11y --}}
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-card focus:px-4 focus:py-2 focus:rounded-xl focus:border focus:border-line-strong">
        Lewati ke konten
    </a>

    <header class="sticky top-0 z-40 bg-card/80 backdrop-blur-sm border-b border-line">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex items-center justify-between h-16">
            {{-- Brand --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-ink">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-ice text-white">
                    <i data-lucide="terminal" class="w-4 h-4"></i>
                </span>
                <span class="text-base tracking-tight">irham<span class="text-ice">.</span>dev</span>
            </a>

            {{-- Desktop nav --}}
            <nav class="hidden md:flex items-center gap-1" aria-label="Navigasi utama">
                @php
                    $nav = [
                        ['label' => 'Home', 'route' => 'home'],
                        ['label' => 'About', 'route' => 'public.about'],
                        ['label' => 'Projects', 'route' => 'public.projects'],
                        ['label' => 'Blog', 'route' => 'public.blog'],
                        ['label' => 'Contact', 'route' => 'public.contact'],
                    ];
                    $current = url()->current();
                @endphp
                @foreach ($nav as $item)
                    <a href="{{ route($item['route']) }}"
                       class="px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ $current === route($item['route']) ? 'text-ice bg-ice/10' : 'text-ink-soft hover:text-ink hover:bg-frost' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            {{-- Right controls: theme toggle + mobile menu --}}
            <div class="flex items-center gap-2">
                <button type="button" onclick="toggleTheme()"
                        class="p-2 rounded-lg border border-line text-ink-soft hover:text-ink hover:border-line-strong transition-colors"
                        aria-label="Ganti tema terang/gelap">
                    <i data-lucide="moon" class="w-4 h-4 dark:hidden"></i>
                    <i data-lucide="sun" class="w-4 h-4 hidden dark:block"></i>
                </button>

                <button type="button" onclick="toggleSnow()"
                        class="p-2 rounded-lg border border-line text-ink-soft hover:text-ink hover:border-line-strong transition-colors"
                        aria-label="Ganti efek salju">
                    <i data-lucide="snowflake" class="w-4 h-4"></i>
                </button>

                {{-- Mobile hamburger --}}
                <button type="button" class="md:hidden p-2 rounded-lg border border-line text-ink"
                        x-data @click="$refs.mobileNav.classList.toggle('hidden')"
                        aria-label="Buka menu navigasi">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
            </div>
        </div>

        {{-- Mobile nav dropdown --}}
        <nav class="md:hidden hidden border-t border-line bg-card px-4 py-3" x-ref="mobileNav" aria-label="Navigasi mobile">
            <div class="flex flex-col gap-1">
                @foreach ($nav as $item)
                    <a href="{{ route($item['route']) }}"
                       class="px-3 py-2 text-sm font-medium rounded-lg {{ $current === route($item['route']) ? 'text-ice bg-ice/10' : 'text-ink-soft hover:text-ink hover:bg-frost' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </nav>
    </header>

    <main id="main" class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
        @yield('content')
    </main>

    <footer class="border-t border-line mt-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-ink">Lazuardi Irham Karaman</p>
                    <p class="text-sm text-ink-soft">Web developer — Laravel, PHP, JavaScript</p>
                </div>
                <nav class="flex items-center gap-4 text-sm text-ink-soft" aria-label="Navigasi footer">
                    <a href="{{ route('home') }}" class="hover:text-ice transition-colors">Home</a>
                    <a href="{{ route('public.projects') }}" class="hover:text-ice transition-colors">Projects</a>
                    <a href="{{ route('public.blog') }}" class="hover:text-ice transition-colors">Blog</a>
                    <a href="{{ route('public.contact') }}" class="hover:text-ice transition-colors">Contact</a>
                </nav>
            </div>
            <p class="mt-6 text-xs font-mono text-ink-soft">
                © {{ date('Y') }} Lazuardi Irham Karaman · Dibangun dengan Laravel + Tailwind · Arctic Bento Grid
            </p>
        </div>
    </footer>

    <script>
        // Re-mount lucide icons after Alpine initializes
        document.addEventListener('alpine:initialized', function () {
            if (window.mountIcons) window.mountIcons();
        });
    </script>
</body>
</html>
