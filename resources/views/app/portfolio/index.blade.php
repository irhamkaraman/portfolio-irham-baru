@extends('layouts.admin')

@section('title', 'Portfolio')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="section-label">Manajemen konten</p>
            <h2 class="text-2xl font-bold text-ink">Portfolio &amp; Project</h2>
        </div>
        <x-admin.button href="{{ route('portfolio.add') }}" icon="plus" size="sm">Tambah</x-admin.button>
    </div>

    <div class="bento-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wider text-ink-soft border-b border-line">
                        <th class="px-5 py-3 font-medium">Judul</th>
                        <th class="px-5 py-3 font-medium">Kategori</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($portfolios as $portfolio)
                        <tr class="hover:bg-frost/60 transition-colors">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ asset('storage/portfolio/' . $portfolio->image) }}" alt="{{ $portfolio->title }}" class="w-12 h-9 object-cover rounded-lg border border-line" loading="lazy">
                                    <span class="font-medium text-ink">{{ $portfolio->title }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <span class="tag">{{ $portfolio->category->name ?? 'Tanpa kategori' }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <x-admin.button href="{{ route('portfolio.edit', $portfolio->id) }}" variant="ghost" icon="pencil" size="sm">Edit</x-admin.button>
                                    <x-admin.delete-modal id="portfolio-{{ $portfolio->id }}" :action="route('portfolio.delete', $portfolio->id)" :message="'Hapus portfolio ' . chr(34) . $portfolio->title . chr(34) . '?'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-12 text-center text-ink-soft">
                                <i data-lucide="folder-open" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                                <p>Belum ada portfolio. Tambahkan sekarang.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
