{{-- Komponen delete-confirmation modal admin Arctic Bento Grid --}}
{{-- Props: id (unique), action (route URL), message --}}
@props([
    'id' => '',
    'action' => '',
    'message' => 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
])

<div x-data="{ open: false }" class="inline-block">
    <button type="button" @click="open = true" {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-1.5 px-2.5 py-1.5 text-xs font-medium rounded-lg border border-red-200 text-red-600 hover:bg-red-50 hover:border-red-300 transition-colors']) }}>
        <i data-lucide="trash-2" class="w-4 h-4"></i> Hapus
    </button>

    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Konfirmasi hapus">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="open = false"></div>
        <div class="relative w-full max-w-sm bg-card border border-line rounded-2xl p-6 shadow-xl" @keydown.escape.window="open = false">
            <div class="flex items-start gap-3">
                <span class="inline-flex items-center justify-center w-10 h-10 shrink-0 rounded-xl bg-red-50 text-red-600">
                    <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                </span>
                <div>
                    <h3 class="text-base font-semibold text-ink">Konfirmasi Hapus</h3>
                    <p class="mt-1 text-sm text-ink-soft">{{ $message }}</p>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-2">
                <button type="button" @click="open = false" class="inline-flex items-center px-3.5 py-2 text-sm font-medium rounded-lg border border-line text-ink-soft hover:text-ink hover:border-line-strong transition-colors">Batal</button>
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
