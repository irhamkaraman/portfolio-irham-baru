@extends('layouts.admin')

@section('title', 'Riwayat Pengalaman')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="section-label">Resume</p>
            <h2 class="text-2xl font-bold text-ink">Riwayat Pengalaman</h2>
        </div>
        <x-admin.button href="{{ route('experience.add') }}" icon="plus" size="sm">Tambah</x-admin.button>
    </div>

    <div class="bento-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wider text-ink-soft border-b border-line">
                        <th class="px-5 py-3 font-medium">Pengalaman</th>
                        <th class="px-5 py-3 font-medium">Tahun</th>
                        <th class="px-5 py-3 font-medium">Deskripsi</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($experiences as $experience)
                        <tr class="hover:bg-frost/60 transition-colors">
                            <td class="px-5 py-4 font-medium text-ink">{{ $experience->title }}</td>
                            <td class="px-5 py-4 text-ink-soft whitespace-nowrap">{{ $experience->start_date }} — {{ $experience->end_date }}</td>
                            <td class="px-5 py-4 text-ink-soft max-w-xs truncate">{{ $experience->description }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <x-admin.button href="{{ route('experience.edit', $experience->id) }}" variant="ghost" icon="pencil" size="sm">Edit</x-admin.button>
                                    <x-admin.delete-modal id="exp-{{ $experience->id }}" :action="route('experience.delete', $experience->id)" :message="'Hapus riwayat pengalaman ' . chr(34) . $experience->title . chr(34) . '?'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center text-ink-soft">
                                <i data-lucide="briefcase" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                                <p>Belum ada riwayat pengalaman.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
