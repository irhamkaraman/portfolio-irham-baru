@extends('layouts.admin')

@section('title', 'Edit Keahlian')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="section-label">Keahlian</p>
            <h2 class="text-2xl font-bold text-ink">Edit Keahlian</h2>
        </div>
        <x-admin.button href="{{ route('services') }}" variant="ghost" icon="arrow-left" size="sm">Kembali</x-admin.button>
    </div>

    <div class="max-w-2xl">
        <form action="{{ route('services.update', $service->id) }}" method="POST" enctype="multipart/form-data" class="bento-card p-6 space-y-5">
            @csrf
            @method('PUT')

            @if($service->icon)
                <div>
                    <p class="text-sm font-medium text-ink mb-2">Ikon saat ini</p>
                    <img src="{{ asset('storage/services/' . $service->icon) }}" alt="{{ $service->title }}" class="w-16 h-16 object-contain rounded-xl border border-line">
                </div>
            @endif

            <x-admin.field name="icon" type="file" label="Ikon" hint="Format .svg disarankan. Kosongkan jika tidak ingin mengganti." />
            <x-admin.field name="title" label="Judul" :value="$service->title" required />
            <x-admin.field name="description" type="textarea" label="Deskripsi" :value="$service->description" rows="4" required />

            <div class="flex items-center gap-2 pt-2">
                <x-admin.button type="submit" icon="check">Perbarui</x-admin.button>
                <x-admin.button href="{{ route('services') }}" variant="ghost">Batal</x-admin.button>
            </div>
        </form>
    </div>
@endsection
