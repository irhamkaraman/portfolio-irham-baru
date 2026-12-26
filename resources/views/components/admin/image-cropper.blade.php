{{-- Komponen Image Cropper (Cropper.js) — Arctic Bento Grid --}}
{{-- Props: name, ratio (e.g. "4/3"), label, hint, current (existing image src), accept --}}
@props([
    'name' => 'image',
    'ratio' => '4/3',
    'label' => 'Gambar',
    'hint' => '',
    'current' => '',
    'accept' => 'image/*',
])

<div class="space-y-1.5"
     x-data="imageCropper({
         name: @js($name),
         ratio: @js($ratio),
         current: @js($current),
     })"
     x-cloak>
    <label for="{{ $name }}" class="block text-sm font-medium text-ink">
        {{ $label }}
        @if($attributes->has('required'))<span class="text-ice">*</span>@endif
    </label>

    {{-- Input file asli (hidden) --}}
    <input type="file" id="{{ $name }}" name="{{ $name }}"
           accept="{{ $accept }}" x-ref="fileInput" @change="onFileChange"
           class="sr-only" {{ $attributes->has('required') ? 'required' : '' }}>

    {{-- Trigger + preview --}}
    <button type="button" @click="$refs.fileInput.click()"
            class="w-full flex flex-col items-center justify-center gap-2 px-4 py-6 rounded-xl border-2 border-dashed border-line-strong hover:border-ice transition-colors">
        <template x-if="!previewUrl">
            <div class="flex flex-col items-center gap-2 text-ink-soft">
                <i data-lucide="image-plus" class="w-6 h-6"></i>
                <span class="text-sm">Klik untuk pilih gambar</span>
            </div>
        </template>
        <template x-if="previewUrl">
            <img :src="previewUrl" alt="Preview" class="max-h-40 rounded-lg border border-line object-contain">
        </template>
    </button>

    {{-- Tombol crop muncul setelah file dipilih --}}
    <div x-show="previewUrl" x-cloak class="flex items-center gap-2">
        <x-admin.button type="button" icon="crop" size="sm" @click="openModal">Crop &amp; Sesuaikan</x-admin.button>
        <button type="button" @click="reset" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 text-xs font-medium rounded-lg border border-line text-ink-soft hover:text-ink hover:border-line-strong transition-colors">
            <i data-lucide="rotate-ccw" class="w-4 h-4"></i> Reset
        </button>
    </div>

    @if($hint)
        <p class="text-sm text-ink-soft">{{ $hint }}</p>
    @endif

    {{-- Error dari server --}}
    <p class="text-sm text-red-600" x-show="serverError" x-text="serverError" role="alert" x-cloak></p>

    {{-- Modal Cropper --}}
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Crop gambar">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click="closeModal"></div>
        <div class="relative w-full max-w-lg bg-card border border-line rounded-2xl p-6 shadow-xl" @keydown.escape.window="closeModal">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-ink">Sesuaikan Gambar</h3>
                <button type="button" @click="closeModal" class="p-1.5 rounded-lg text-ink-soft hover:bg-frost" aria-label="Tutup">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <div class="relative w-full bg-frost rounded-xl overflow-hidden" style="aspect-ratio: {{ $ratio }};">
                <img x-ref="cropImage" :src="cropSrc" alt="Gambar yang akan di-crop" class="max-w-full block">
            </div>

            <div class="mt-4 flex items-center justify-between gap-2">
                <div class="flex items-center gap-1.5">
                    <button type="button" @click="rotate(-90)" class="p-2 rounded-lg border border-line text-ink-soft hover:text-ink hover:border-line-strong" aria-label="Putar kiri"><i data-lucide="rotate-ccw" class="w-4 h-4"></i></button>
                    <button type="button" @click="rotate(90)" class="p-2 rounded-lg border border-line text-ink-soft hover:text-ink hover:border-line-strong" aria-label="Putar kanan"><i data-lucide="rotate-cw" class="w-4 h-4"></i></button>
                </div>
                <div class="flex items-center gap-2">
                    <x-admin.button type="button" variant="ghost" size="sm" @click="closeModal">Batal</x-admin.button>
                    <x-admin.button type="button" icon="check" size="sm" @click="applyCrop">Terapkan</x-admin.button>
                </div>
            </div>
        </div>
    </div>
</div>
