@extends('layouts.admin')

@section('title', 'Teknologi')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="section-label">Profil</p>
            <h2 class="text-2xl font-bold text-ink">Teknologi yang Digunakan</h2>
        </div>
        <x-admin.button href="{{ route('tech-images.add') }}" icon="plus" size="sm">Tambah</x-admin.button>
    </div>

    <div class="bento-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wider text-ink-soft border-b border-line">
                        <th class="px-5 py-3 font-medium">Gambar</th>
                        <th class="px-5 py-3 font-medium">URL</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($technologies as $technology)
                        <tr class="hover:bg-frost/60 transition-colors">
                            <td class="px-5 py-4">
                                <img src="{{ asset('storage/technologies/' . $technology->image) }}" alt="{{ $technology->image }}" class="w-14 h-14 object-contain rounded-lg border border-line" loading="lazy">
                            </td>
                            <td class="px-5 py-4">
                                <a href="{{ $technology->url }}" target="_blank" rel="noopener noreferrer" class="text-ice hover:underline inline-flex items-center gap-1">
                                    Kunjungi <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                                </a>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end">
                                    <x-admin.delete-modal id="tech-{{ $technology->id }}" :action="route('tech-images.delete', $technology->id)" message="Hapus gambar teknologi ini?" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-12 text-center text-ink-soft">
                                <i data-lucide="cpu" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                                <p>Belum ada teknologi.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
