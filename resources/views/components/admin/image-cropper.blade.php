{{-- Komponen Image Cropper (Cropper.js) — vanilla JS + data-* (100% CSP-safe, TANPA Alpine) --}}
{{-- Props: name, ratio (e.g. "4/3"), label, hint, current (existing image src), accept, max-width --}}
@props([
    'name' => 'image',
    'ratio' => '4/3',
    'label' => 'Gambar',
    'hint' => '',
    'current' => '',
    'accept' => 'image/*',
    'maxWidth' => '1600',
])

<div class="image-cropper space-y-1.5"
     data-cropper
     data-cropper-name="{{ $name }}"
     data-cropper-ratio="{{ $ratio }}"
     data-cropper-max-width="{{ $maxWidth }}"
     data-cropper-current="{{ $current }}">
    <label for="{{ $name }}" class="block text-sm font-medium text-ink">
        {{ $label }}
        @if($attributes->has('required'))<span class="text-ice">*</span>@endif
    </label>

    {{-- Input file asli (hidden) — diisi via DataTransfer setelah crop --}}
    <input type="file" id="{{ $name }}" name="{{ $name }}"
           accept="{{ $accept }}" data-cropper-input
           class="sr-only" {{ $attributes->has('required') ? 'required' : '' }}>

    {{-- Trigger + preview — klik ATAU drag & drop file ke sini --}}
    <button type="button" data-cropper-trigger
            class="w-full flex flex-col items-center justify-center gap-2 px-4 py-6 rounded-xl border-2 border-dashed border-line-strong hover:border-ice transition-colors">
        <span data-cropper-placeholder class="flex flex-col items-center gap-2 text-ink-soft">
            <i data-lucide="image-plus" class="w-6 h-6"></i>
            <span class="text-sm">Klik atau seret gambar ke sini</span>
            @if($ratio)
                <span class="text-xs text-ink-soft/70" data-cropper-ratio-info>Rasio {{ str_replace('/', ':', $ratio) }}</span>
            @endif
        </span>
        <img data-cropper-preview alt="Preview" class="hidden max-h-40 rounded-lg border border-line object-contain">
    </button>

    {{-- Tombol crop & reset — muncul setelah file dipilih / ada gambar --}}
    <div data-cropper-actions class="hidden flex items-center gap-2">
        <button type="button" data-cropper-crop
                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-lg bg-ice text-white hover:opacity-90 transition-opacity">
            <i data-lucide="crop" class="w-4 h-4"></i> Crop &amp; Sesuaikan
        </button>
        <button type="button" data-cropper-reset
                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 text-xs font-medium rounded-lg border border-line text-ink-soft hover:text-ink hover:border-line-strong transition-colors">
            <i data-lucide="rotate-ccw" class="w-4 h-4"></i> Reset
        </button>
    </div>

    @if($hint)
        <p class="text-sm text-ink-soft">{{ $hint }}</p>
    @endif

    {{-- Error dari server / validasi client --}}
    <p data-cropper-error class="hidden text-sm text-red-600" role="alert"></p>

    {{-- Ukuran file hasil kompresi (diisi setelah crop) --}}
    <p data-cropper-size class="hidden text-xs text-ink-soft"></p>

    {{-- Modal Cropper.js --}}
    <div data-cropper-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Crop gambar" aria-hidden="true">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" data-cropper-backdrop></div>
        <div class="relative w-full max-w-lg bg-card border border-line rounded-2xl p-6 shadow-xl">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-ink">Sesuaikan Gambar</h3>
                <button type="button" data-cropper-close class="p-1.5 rounded-lg text-ink-soft hover:bg-frost" aria-label="Tutup">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            {{-- Area crop — rasio dikunci oleh Cropper.js (aspectRatio) --}}
            <div class="relative w-full bg-frost rounded-xl overflow-hidden" style="aspect-ratio: {{ $ratio }};">
                <img data-cropper-image alt="Gambar yang akan di-crop" class="max-w-full block">
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-1.5">
                    <button type="button" data-cropper-rotate="-90" class="p-2 rounded-lg border border-line text-ink-soft hover:text-ink hover:border-line-strong" aria-label="Putar kiri"><i data-lucide="rotate-ccw" class="w-4 h-4"></i></button>
                    <button type="button" data-cropper-rotate="90" class="p-2 rounded-lg border border-line text-ink-soft hover:text-ink hover:border-line-strong" aria-label="Putar kanan"><i data-lucide="rotate-cw" class="w-4 h-4"></i></button>
                    <span class="mx-1 w-px h-5 bg-line"></span>
                    <button type="button" data-cropper-zoom="-0.1" class="p-2 rounded-lg border border-line text-ink-soft hover:text-ink hover:border-line-strong" aria-label="Perkecil"><i data-lucide="zoom-out" class="w-4 h-4"></i></button>
                    <button type="button" data-cropper-zoom="0.1" class="p-2 rounded-lg border border-line text-ink-soft hover:text-ink hover:border-line-strong" aria-label="Perbesar"><i data-lucide="zoom-in" class="w-4 h-4"></i></button>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" data-cropper-cancel class="inline-flex items-center px-3.5 py-2 text-sm font-medium rounded-lg border border-line text-ink-soft hover:text-ink hover:border-line-strong transition-colors">Batal</button>
                    <button type="button" data-cropper-apply class="inline-flex items-center gap-1.5 px-3.5 py-2 text-sm font-medium rounded-lg bg-ice text-white hover:opacity-90 transition-opacity">
                        <i data-lucide="check" class="w-4 h-4"></i> Terapkan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
