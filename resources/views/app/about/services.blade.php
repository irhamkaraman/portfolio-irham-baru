@extends('layouts.admin')

@section('title', 'Keahlian Saya')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="section-label">Profil</p>
            <h2 class="text-2xl font-bold text-ink">Keahlian Saya</h2>
        </div>
    </div>

    <div class="bento-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wider text-ink-soft border-b border-line">
                        <th class="px-5 py-3 font-medium">Ikon</th>
                        <th class="px-5 py-3 font-medium">Deskripsi</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($services as $service)
                        <tr class="hover:bg-frost/60 transition-colors">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ asset('storage/services/' . $service->icon) }}" alt="{{ $service->title }}" class="w-9 h-9 object-contain rounded-lg border border-line" loading="lazy">
                                    <span class="font-medium text-ink">{{ $service->title }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-ink-soft max-w-md">{{ $service->description }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end">
                                    <x-admin.button href="{{ route('services.edit', $service->id) }}" variant="ghost" icon="pencil" size="sm">Edit</x-admin.button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-12 text-center text-ink-soft">
                                <i data-lucide="sparkles" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                                <p>Belum ada keahlian.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
