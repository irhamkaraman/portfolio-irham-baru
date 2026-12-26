@extends('layouts.admin')

@section('title', 'Tim')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="section-label">Profil</p>
            <h2 class="text-2xl font-bold text-ink">Tim</h2>
        </div>
        <x-admin.button href="{{ route('team.add') }}" icon="plus" size="sm">Tambah</x-admin.button>
    </div>

    <div class="bento-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wider text-ink-soft border-b border-line">
                        <th class="px-5 py-3 font-medium">Profil</th>
                        <th class="px-5 py-3 font-medium">Deskripsi</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($teams as $team)
                        <tr class="hover:bg-frost/60 transition-colors">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ asset('storage/teams/' . $team->avatar) }}" alt="{{ $team->name }}" class="w-10 h-10 rounded-full object-cover border border-line" loading="lazy">
                                    <span class="font-medium text-ink">{{ $team->name }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-ink-soft max-w-xs truncate">{{ $team->description }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <x-admin.button href="{{ route('team.edit', $team->id) }}" variant="ghost" icon="pencil" size="sm">Edit</x-admin.button>
                                    <x-admin.delete-modal id="team-{{ $team->id }}" :action="route('team.delete', $team->id)" message="Hapus anggota tim &quot;{{ $team->name }}&quot;?" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-12 text-center text-ink-soft">
                                <i data-lucide="users" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                                <p>Belum ada anggota tim.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
