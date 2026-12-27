<!DOCTYPE html>
<html lang="id" data-design="editorial">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @include('components.seo')

    {{-- Editorial fonts: Syne (display) + Inter (body) + JetBrains Mono (meta) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <link rel="shortcut icon" href="{{ asset('storage/favicon/' . ($user->favicon ?? '')) }}" type="image/x-icon">

    {{-- Vite built assets (Tailwind + app.js) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased bg-canvas text-ink">
    {{-- Coral cursor dot (desktop only) --}}
    <div class="coral-cursor-dot" aria-hidden="true"></div>

    {{-- Skip link for a11y --}}
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-card focus:px-4 focus:py-2 focus:rounded-xl focus:border focus:border-line-strong">
        Lewati ke konten
    </a>

    {{-- Editorial navbar — 72px, transparent, dark blur on scroll. NO admin/login links. --}}
    <header class="nav-editorial sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex items-center justify-between h-[72px]">
            {{-- Brand --}}
            <a href="{{ route('home') }}" class="font-display text-lg tracking-tight text-foreground">
                irham<span class="text-primary">.</span>dev
            </a>

            {{-- Desktop nav --}}
            <nav class="hidden md:flex items-center gap-8" aria-label="Navigasi utama">
                @php
                    $nav = [
                        ['label' => 'Projects', 'route' => 'public.projects'],
                        ['label' => 'Blog', 'route' => 'public.blog'],
                        ['label' => 'About', 'route' => 'public.about'],
                    ];
                    $current = url()->current();
                @endphp
                @foreach ($nav as $item)
                    <a href="{{ route($item['route']) }}"
                       data-cursor="small" class="eyebrow !tracking-[0.18em] hover:text-primary transition-colors {{ $current === route($item['route']) ? 'text-primary' : 'text-muted-foreground' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <a href="{{ route('public.contact') }}" data-magnetic class="btn-coral !py-2.5 !px-5 !text-sm">
                    Contact
                </a>
            </nav>

            {{-- Mobile: Contact pill + menu button --}}
            <div class="flex md:hidden items-center gap-3">
                <a href="{{ route('public.contact') }}" class="btn-coral !py-2 !px-4 !text-xs">Contact</a>
                <button type="button" class="text-foreground p-2" data-menu-toggle
                        aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobileMenu">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>
    </header>

    {{-- Mobile menu overlay — fullscreen black. Hidden by default via CSS
         (.mobile-menu-overlay display:none; shown with .is-open).
         Vanilla JS toggles it — CSP-safe, no Alpine dependency. --}}
    <div class="mobile-menu-overlay" id="mobileMenu" role="dialog" aria-modal="true" aria-label="Menu navigasi">
        <div class="flex items-center justify-between mb-10">
            <span class="font-display text-lg text-foreground">irham<span class="text-primary">.</span>dev</span>
            <button type="button" class="text-foreground p-2" data-menu-close
                    aria-label="Tutup menu navigasi">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        <nav class="flex flex-col gap-8" aria-label="Navigasi mobile">
            @foreach ($nav as $item)
                <a href="{{ route($item['route']) }}" class="font-display text-4xl text-foreground hover:text-primary transition-colors" data-menu-close>
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a href="{{ route('public.contact') }}" class="font-display text-4xl text-primary" data-menu-close>
                Contact
            </a>
        </nav>
    </div>

    <main id="main" class="bg-canvas">
        @yield('content')
    </main>

    {{-- Editorial footer — near-black, single row --}}
    <footer class="bg-canvas border-t border-line">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <p class="font-display text-sm tracking-tight text-foreground">
                {{ \App\Support\NameCleaner::clean($user->name) }}
            </p>
            <nav class="flex items-center gap-6" aria-label="Navigasi sosial">
                @if ($user->email)
                    <a href="mailto:{{ $user->email }}" data-cursor="small" data-magnetic class="eyebrow !tracking-[0.14em] hover:text-primary transition-colors" title="Email">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </a>
                @endif
                @if ($user->github)
                    <a href="{{ $user->github }}" data-cursor="small" data-magnetic target="_blank" rel="noopener noreferrer" class="eyebrow !tracking-[0.14em] hover:text-primary transition-colors" title="GitHub">
                        <i data-lucide="github" class="w-4 h-4"></i>
                    </a>
                @endif
                @if ($user->linkedin)
                    <a href="{{ $user->linkedin }}" data-cursor="small" data-magnetic target="_blank" rel="noopener noreferrer" class="eyebrow !tracking-[0.14em] hover:text-primary transition-colors" title="LinkedIn">
                        <i data-lucide="linkedin" class="w-4 h-4"></i>
                    </a>
                @endif
                @if ($user->instagram)
                    <a href="{{ $user->instagram }}" data-cursor="small" data-magnetic target="_blank" rel="noopener noreferrer" class="eyebrow !tracking-[0.14em] hover:text-primary transition-colors" title="Instagram">
                        <i data-lucide="instagram" class="w-4 h-4"></i>
                    </a>
                @endif
            </nav>
            <p class="eyebrow !tracking-[0.14em] text-muted-foreground">© {{ date('Y') }}</p>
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
