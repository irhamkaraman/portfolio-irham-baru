@extends('layouts.public')

@php
    $cleanName = \App\Support\NameCleaner::clean($user->name);
    $title = 'Kontak — ' . $cleanName;
    $description = 'Hubungi ' . $cleanName . ': kirim pesan langsung melalui formulir kontak.';
@endphp

@section('content')
<section class="max-w-6xl mx-auto px-4 sm:px-6 pt-20 md:pt-28 pb-24 md:pb-32">
    <p class="eyebrow mb-4">Contact</p>
    <h1 data-cursor="blend" class="font-display text-[clamp(40px,6vw,88px)] leading-[0.95] text-foreground">Let's talk</h1>
    <p class="text-muted-foreground mt-6 max-w-xl text-lg">Punya pertanyaan atau ingin bekerja sama? Kirim pesan.</p>

    <div class="grid md:grid-cols-5 gap-12 mt-16">
        {{-- Contact info --}}
        <div class="md:col-span-2 space-y-10">
            <div class="border-t border-line pt-8">
                <p class="eyebrow mb-3">Email</p>
                <a href="mailto:{{ $user->email }}" data-cursor="small" class="font-display text-lg text-foreground hover:text-primary break-all">{{ $user->email }}</a>
            </div>
            @if ($user->whatsapp)
            <div class="border-t border-line pt-8">
                <p class="eyebrow mb-3">WhatsApp</p>
                <a href="https://wa.me/{{ preg_replace('/\D/', '', $user->whatsapp) }}" target="_blank" rel="noopener noreferrer"
                   data-cursor="small" class="font-display text-lg text-foreground hover:text-primary">{{ $user->whatsapp }}</a>
            </div>
            @endif
            <div class="border-t border-line pt-8">
                <p class="eyebrow mb-3">Location</p>
                <p class="text-muted-foreground">{{ $user->address }}</p>
            </div>
            <div class="border-t border-line pt-8 flex gap-4">
                @if ($user->github)
                    <a href="{{ $user->github }}" data-cursor="small" target="_blank" rel="noopener noreferrer" class="text-muted-foreground hover:text-primary transition-colors" title="GitHub">
                        <i data-lucide="github" class="w-5 h-5"></i>
                    </a>
                @endif
                @if ($user->linkedin)
                    <a href="{{ $user->linkedin }}" data-cursor="small" target="_blank" rel="noopener noreferrer" class="text-muted-foreground hover:text-primary transition-colors" title="LinkedIn">
                        <i data-lucide="linkedin" class="w-5 h-5"></i>
                    </a>
                @endif
                @if ($user->instagram)
                    <a href="{{ $user->instagram }}" data-cursor="small" target="_blank" rel="noopener noreferrer" class="text-muted-foreground hover:text-primary transition-colors" title="Instagram">
                        <i data-lucide="instagram" class="w-5 h-5"></i>
                    </a>
                @endif
            </div>
        </div>

        {{-- Contact form (POST -> contact.store, @csrf, throttle:10,1) --}}
        <div class="md:col-span-3">
            @if (session('success'))
                <div class="mb-6 px-5 py-4 rounded-xl bg-primary/10 border border-primary/30 text-primary text-sm" role="status">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-6 px-5 py-4 rounded-xl bg-primary/10 border border-primary/30 text-primary text-sm" role="alert">
                    <p class="font-medium">Periksa kembali isian Anda:</p>
                    <ul class="list-disc list-inside mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                @csrf
                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="eyebrow !tracking-[0.14em] block mb-3">Nama</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                               class="field-editorial" placeholder="Nama Anda">
                        @error('name')<p class="text-primary text-sm mt-2">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="eyebrow !tracking-[0.14em] block mb-3">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                               class="field-editorial" placeholder="email@contoh.com">
                        @error('email')<p class="text-primary text-sm mt-2">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label for="message" class="eyebrow !tracking-[0.14em] block mb-3">Pesan</label>
                    <textarea id="message" name="message" rows="6" required
                              class="field-editorial" placeholder="Tulis pesan Anda...">{{ old('message') }}</textarea>
                    @error('message')<p class="text-primary text-sm mt-2">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="btn-coral">
                    <i data-lucide="send" class="w-4 h-4"></i> Kirim Pesan
                </button>
                {{-- Rate limit hint (throttle:10,1) — user-friendly --}}
                <p class="text-xs text-muted-foreground">Maksimal 10 pesan per menit. Terima kasih.</p>
            </form>
        </div>
    </div>
</section>
@endsection
