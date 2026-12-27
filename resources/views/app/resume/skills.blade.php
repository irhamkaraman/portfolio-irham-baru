@extends('layouts.admin')

@section('title', 'Skill')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="section-label">Resume</p>
            <h2 class="text-2xl font-bold text-ink">Skill yang Dimiliki</h2>
        </div>
        <x-admin.button href="{{ route('skills.add') }}" icon="plus" size="sm">Tambah</x-admin.button>
    </div>

    <div class="bento-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wider text-ink-soft border-b border-line">
                        <th class="px-5 py-3 font-medium">Skill</th>
                        <th class="px-5 py-3 font-medium">Kemampuan</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($skills as $skill)
                        <tr class="hover:bg-frost/60 transition-colors">
                            <td class="px-5 py-4 font-medium text-ink">{{ $skill->title }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="h-2 w-40 rounded-full bg-frost overflow-hidden">
                                        <div class="h-full rounded-full bg-ice" style="width: {{ min(100, max(0, $skill->range)) }}%"></div>
                                    </div>
                                    <span class="text-xs text-ink-soft font-mono">{{ $skill->range }}%</span>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <x-admin.button href="{{ route('skills.edit', $skill->id) }}" variant="ghost" icon="pencil" size="sm">Edit</x-admin.button>
                                    <x-admin.delete-modal id="skill-{{ $skill->id }}" :action="route('skills.delete', $skill->id)" :message="'Hapus skill ' . chr(34) . $skill->title . chr(34) . '?'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-12 text-center text-ink-soft">
                                <i data-lucide="zap" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                                <p>Belum ada skill.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
