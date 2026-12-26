@extends('layouts.admin')

@section('title', 'Edit Tim')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="section-label">Tim</p>
            <h2 class="text-2xl font-bold text-ink">Edit Tim</h2>
        </div>
        <x-admin.button href="{{ route('team') }}" variant="ghost" icon="arrow-left" size="sm">Kembali</x-admin.button>
    </div>

    <div class="max-w-2xl">
        <form action="{{ route('team.update', $team->id) }}" method="POST" enctype="multipart/form-data" class="bento-card p-6 space-y-5">
            @csrf
            @method('PUT')

            @if($team->avatar)
                <div>
                    <p class="text-sm font-medium text-ink mb-2">Avatar saat ini</p>
                    <img src="{{ asset('storage/teams/' . $team->avatar) }}" alt="{{ $team->name }}" class="w-16 h-16 rounded-2xl object-cover border border-line">
                </div>
            @endif

            <x-admin.image-cropper name="avatar" ratio="1/1" label="Avatar Baru" hint="Kosongkan jika tidak ingin mengganti. Ukuran 1:1." :current="$team->avatar ? asset('storage/teams/' . $team->avatar) : ''" />
            <x-admin.field name="name" label="Nama" :value="$team->name" required />
            <x-admin.field name="description" type="textarea" label="Deskripsi" :value="$team->description" rows="4" required />

            <div class="flex items-center gap-2 pt-2">
                <x-admin.button type="submit" icon="check">Perbarui</x-admin.button>
                <x-admin.button href="{{ route('team') }}" variant="ghost">Batal</x-admin.button>
            </div>
        </form>
    </div>
@endsection
