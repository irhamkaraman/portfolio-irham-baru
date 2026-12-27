{{-- Komponen delete-confirmation modal admin (vanilla JS + data-* — 100% CSP-safe) --}}
{{-- Props: id (unique), action (route URL), message --}}
@props([
    'id' => '',
    'action' => '',
    'message' => 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
])

<div class="inline-block">
    {{-- Tombol trigger — membawa pesan & target modal via data-* (dibaca via dataset, ditampilkan dengan textContent) --}}
    <button type="button"
            data-delete-open
            data-delete-target="{{ $id }}"
            data-delete-message="{{ $message }}"
            {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-1.5 px-2.5 py-1.5 text-xs font-medium rounded-lg border border-red-200 text-red-600 hover:bg-red-50 hover:border-red-300 transition-colors']) }}>
        <i data-lucide="trash-2" class="w-4 h-4"></i> Hapus
    </button>

    {{-- Modal — selalu di DOM, hidden via .hidden; isi teks di-set oleh JS (textContent) --}}
    <div id="{{ $id }}" data-delete-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Konfirmasi hapus" aria-hidden="true">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" data-delete-close></div>
        <div class="relative w-full max-w-sm bg-card border border-line rounded-2xl p-6 shadow-xl">
            <div class="flex items-start gap-3">
                <span class="inline-flex items-center justify-center w-10 h-10 shrink-0 rounded-xl bg-red-50 text-red-600">
                    <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                </span>
                <div>
                    <h3 class="text-base font-semibold text-ink" data-delete-title>Konfirmasi Hapus</h3>
                    {{-- Pesan diisi JS via textContent (anti-XSS); fallback = pesan default ter-escape --}}
                    <p class="mt-1 text-sm text-ink-soft" data-delete-text>{{ $message }}</p>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-2">
                <button type="button" data-delete-close class="inline-flex items-center px-3.5 py-2 text-sm font-medium rounded-lg border border-line text-ink-soft hover:text-ink hover:border-line-strong transition-colors">Batal</button>
                <form action="{{ $action }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-sm font-medium rounded-lg bg-red-600 text-white hover:bg-red-700 transition-colors">
                        <i data-lucide="trash-2" class="w-4 h-4"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
