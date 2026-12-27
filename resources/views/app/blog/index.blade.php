@extends('layouts.admin')

@section('title', 'Blog')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="section-label">Manajemen konten</p>
            <h2 class="text-2xl font-bold text-ink">Blog</h2>
        </div>
        <x-admin.button href="{{ route('blog.add') }}" icon="plus" size="sm">Tambah</x-admin.button>
    </div>

    <div class="bento-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wider text-ink-soft border-b border-line">
                        <th class="px-5 py-3 font-medium">Judul</th>
                        <th class="px-5 py-3 font-medium">Deskripsi</th>
                        <th class="px-5 py-3 font-medium">Publish</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($blogs as $blog)
                        <tr class="hover:bg-frost/60 transition-colors">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ asset('storage/blogs/' . $blog->image) }}" alt="{{ $blog->title }}" class="w-14 h-10 object-cover rounded-lg border border-line" loading="lazy">
                                    <span class="font-medium text-ink">{{ $blog->title }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-ink-soft max-w-xs truncate">{{ $blog->description }}</td>
                            <td class="px-5 py-4 text-ink-soft whitespace-nowrap">{{ \Carbon\Carbon::parse($blog->published_at)->format('d M Y') }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <x-admin.button href="{{ route('blog.edit', $blog->id) }}" variant="ghost" icon="pencil" size="sm">Edit</x-admin.button>
                                    <x-admin.delete-modal id="blog-{{ $blog->id }}" :action="route('blog.delete', $blog->id)" :message="'Hapus blog ' . chr(34) . $blog->title . chr(34) . '?'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center text-ink-soft">
                                <i data-lucide="newspaper" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                                <p>Belum ada artikel blog.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
