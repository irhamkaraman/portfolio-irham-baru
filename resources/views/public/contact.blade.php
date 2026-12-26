@extends('layouts.public')

@php
    $cleanName = \App\Support\NameCleaner::clean($user->name);
    $title = 'Kontak — ' . $cleanName;
    $description = 'Hubungi ' . $cleanName . ': kirim pesan langsung melalui formulir kontak.';
@endphp

@section('content')
<nav class="text-sm text-ink-soft mb-6 font-mono" aria-label="Breadcrumb">
    <a href="{{ route('home') }}" class="hover:text-ice">Home</a> <span class="mx-1">/</span>
    <span class="text-ink">Kontak</span>
</nav>

<header class="mb-8">
    <h1 class="text-3xl font-bold text-ink">Kontak</h1>
    <p class="text-ink-soft mt-2">Punya pertanyaan atau ingin bekerja sama? Kirim pesan.</p>
</header>

<div class="bento-grid">
    {{-- Contact info card --}}
    <div class="bento-card p-6 md:col-span-4 reveal">
        <p class="section-label mb-4">Info Kontak</p>
        <ul class="space-y-4 text-sm">
            <li class="flex items-start gap-3">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-ice-tint text-ice shrink-0">
                    <i data-lucide="mail" class="w-4 h-4"></i>
                </span>
                <div>
                    <p class="font-medium text-ink">Email</p>
                    <a href="mailto:{{ $user->email }}" class="text-ink-soft hover:text-ice break-all">{{ $user->email }}</a>
                </div>
            </li>
            @if ($user->whatsapp)
            <li class="flex items-start gap-3">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-ice-tint text-ice shrink-0">
                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                </span>
                <div>
                    <p class="font-medium text-ink">WhatsApp</p>
                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $user->whatsapp) }}" target="_blank" rel="noopener noreferrer" class="text-ink-soft hover:text-ice">{{ $user->whatsapp }}</a>
                </div>
            </li>
            @endif
            <li class="flex items-start gap-3">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-ice-tint text-ice shrink-0">
                    <i data-lucide="map-pin" class="w-4 h-4"></i>
                </span>
                <div>
                    <p class="font-medium text-ink">Lokasi</p>
                    <p class="text-ink-soft">{{ $user->address }}</p>
                </div>
            </li>
        </ul>
    </div>

    {{-- Contact form (POST -> contact.store, @csrf, throttle:10,1) --}}
    <div class="bento-card p-6 md:col-span-8 reveal">
        <p class="section-label mb-4">Kirim Pesan</p>

        @if (session('success'))
            <div class="mb-4 px-4 py-3 rounded-xl bg-ice-tint border border-ice/30 text-ice-dark text-sm" role="status">
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-4 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm" role="alert">
                <p class="font-medium">Periksa kembali isian Anda:</p>
                <ul class="list-disc list-inside mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="field-label">Nama</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                           class="field-input" placeholder="Nama Anda">
                    @error('name')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="field-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           class="field-input" placeholder="email@contoh.com">
                    @error('email')<p class="field-error">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label for="message" class="field-label">Pesan</label>
                <textarea id="message" name="message" rows="5" required
                          class="field-input" placeholder="Tulis pesan Anda...">{{ old('message') }}</textarea>
                @error('message')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="btn btn-primary">
                <i data-lucide="send" class="w-4 h-4"></i> Kirim Pesan
            </button>
            {{-- Rate limit hint (throttle:10,1) — user-friendly --}}
            <p class="text-xs text-ink-soft">Maksimal 10 pesan per menit. Terima kasih.</p>
        </form>
    </div>
</div>
@endsection
