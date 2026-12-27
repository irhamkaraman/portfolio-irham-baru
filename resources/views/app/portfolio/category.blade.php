@extends('layouts.admin')

@section('title', 'Kategori Portfolio')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="section-label">Portfolio</p>
            <h2 class="text-2xl font-bold text-ink">Kategori</h2>
        </div>
        <x-admin.button href="{{ route('category.add') }}" icon="plus" size="sm">Tambah</x-admin.button>
    </div>

    <div class="bento-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wider text-ink-soft border-b border-line">
                        <th class="px-5 py-3 font-medium">Nama</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-frost/60 transition-colors">
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-2">
                                    <i data-lucide="folder" class="w-4 h-4 text-ice"></i>
                                    <span class="font-medium text-ink">{{ $category->name }}</span>
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <x-admin.button href="{{ route('category.edit', $category->id) }}" variant="ghost" icon="pencil" size="sm">Edit</x-admin.button>
                                    <x-admin.delete-modal id="category-{{ $category->id }}" :action="route('category.delete', $category->id)" :message="'Hapus kategori ' . chr(34) . $category->name . chr(34) . '? Portfolio terkait akan ikut terhapus.'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="px-5 py-12 text-center text-ink-soft">
                                <i data-lucide="folder-open" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                                <p>Belum ada kategori.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
