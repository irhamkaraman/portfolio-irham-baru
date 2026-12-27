@extends('layouts.admin')

@section('title', 'Riwayat Pendidikan')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="section-label">Resume</p>
            <h2 class="text-2xl font-bold text-ink">Riwayat Pendidikan</h2>
        </div>
        <x-admin.button href="{{ route('education.add') }}" icon="plus" size="sm">Tambah</x-admin.button>
    </div>

    <div class="bento-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wider text-ink-soft border-b border-line">
                        <th class="px-5 py-3 font-medium">Instansi</th>
                        <th class="px-5 py-3 font-medium">Tahun</th>
                        <th class="px-5 py-3 font-medium">Deskripsi</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($educations as $education)
                        <tr class="hover:bg-frost/60 transition-colors">
                            <td class="px-5 py-4 font-medium text-ink">{{ $education->school }}</td>
                            <td class="px-5 py-4 text-ink-soft whitespace-nowrap">{{ $education->start_date }} — {{ $education->end_date }}</td>
                            <td class="px-5 py-4 text-ink-soft max-w-xs truncate">{{ $education->description }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <x-admin.button href="{{ route('education.edit', $education->id) }}" variant="ghost" icon="pencil" size="sm">Edit</x-admin.button>
                                    <x-admin.delete-modal id="edu-{{ $education->id }}" :action="route('education.delete', $education->id)" :message="'Hapus riwayat pendidikan ' . chr(34) . $education->school . chr(34) . '?'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center text-ink-soft">
                                <i data-lucide="graduation-cap" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                                <p>Belum ada riwayat pendidikan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
