@extends('layouts.admin')

@section('title', 'Tambah Skill')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="section-label">Resume</p>
            <h2 class="text-2xl font-bold text-ink">Tambah Skill Baru</h2>
        </div>
        <x-admin.button href="{{ route('skills') }}" variant="ghost" icon="arrow-left" size="sm">Kembali</x-admin.button>
    </div>

    <div class="max-w-2xl">
        <form action="{{ route('skills.store') }}" method="POST" class="bento-card p-6 space-y-5">
            @csrf
            <x-admin.field name="title" label="Skill" placeholder="Nama skill" required />
            <div class="space-y-1.5">
                <label for="range" class="block text-sm font-medium text-ink">Tingkat Kemampuan</label>
                <div class="flex items-center gap-3">
                    <input type="range" id="range" name="range" min="1" max="100" step="1" value="{{ old('range', 50) }}"
                           oninput="this.nextElementSibling.innerText = this.value + '%'"
                           class="field-range flex-1">
                    <span class="text-sm font-mono text-ink-soft w-12 text-right" x-text="''">50%</span>
                </div>
                @error('range')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="flex items-center gap-2 pt-2">
                <x-admin.button type="submit" icon="plus">Tambah</x-admin.button>
                <x-admin.button href="{{ route('skills') }}" variant="ghost">Batal</x-admin.button>
            </div>
        </form>
    </div>
@endsection
