<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Login: noindex, nofollow, noarchive, nosnippet --}}
    <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
    <title>Masuk — Admin Lazuardi Irham Karaman</title>
    <meta name="color-scheme" content="light dark">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen antialiased bg-canvas text-ink flex items-center justify-center px-4">
    <div class="w-full max-w-md">
        {{-- Theme toggle --}}
        <div class="flex justify-end mb-4">
            <button type="button" onclick="toggleTheme()" class="p-2 rounded-lg border border-line text-ink-soft hover:text-ink hover:border-line-strong transition-colors" aria-label="Ganti tema">
                <i data-lucide="moon" class="w-4 h-4"></i>
            </button>
        </div>

        <div class="bento-card p-8">
            {{-- Logo --}}
            <div class="flex items-center gap-2 mb-6">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-ice text-white">
                    <i data-lucide="terminal" class="w-5 h-5"></i>
                </span>
                <span class="text-lg font-bold text-ink">irham<span class="text-ice">.</span>dev</span>
            </div>

            <h1 class="text-xl font-bold text-ink">Masuk Admin</h1>
            <p class="text-sm text-ink-soft mt-1 mb-6">Masukkan kredensial untuk mengakses dashboard.</p>

            {{-- Error / 429 / flash --}}
            @if ($errors->any())
                <div class="mb-4 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm" role="alert">
                    <p class="font-medium">Periksa kembali:</p>
                    <ul class="list-disc list-inside mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if (session('status') || session('error'))
                <div class="mb-4 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm" role="alert">
                    {{ session('status') ?? session('error') }}
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="field-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                           class="field-input" placeholder="email@contoh.com">
                    @error('email')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="field-label">Password</label>
                    <input type="password" id="password" name="password" required
                           class="field-input" placeholder="••••••••">
                    @error('password')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-ink-soft">
                        <input type="checkbox" name="remember" class="rounded border-line-strong text-ice focus:ring-ice">
                        Ingat saya
                    </label>
                    <span class="text-xs text-ink-soft">Maks 5 percobaan/menit</span>
                </div>
                <button type="submit" class="btn btn-primary w-full">
                    <i data-lucide="log-in" class="w-4 h-4"></i> Masuk
                </button>
            </form>

            <p class="text-center text-sm text-ink-soft mt-6">
                <a href="{{ route('home') }}" class="hover:text-ice flex items-center justify-center gap-1">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke situs
                </a>
            </p>
        </div>
    </div>
    <script>
        document.addEventListener('alpine:initialized', function () {
            if (window.mountIcons) window.mountIcons();
        });
    </script>
</body>
</html>
