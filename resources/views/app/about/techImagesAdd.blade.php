@extends('layouts.admin')

@section('title', 'Tambah Teknologi')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="section-label">Teknologi</p>
            <h2 class="text-2xl font-bold text-ink">Buat List Baru</h2>
        </div>
        <x-admin.button href="{{ route('tech-images') }}" variant="ghost" icon="arrow-left" size="sm">Kembali</x-admin.button>
    </div>

    <div class="max-w-2xl">
        <form action="{{ route('tech-images.store') }}" method="POST" enctype="multipart/form-data" class="bento-card p-6 space-y-5">
            @csrf
            <x-admin.image-cropper name="image" ratio="1/1" label="Gambar" hint="Format .png / .jpg / .jpeg, ukuran 1:1 (disarankan)." max-width="800" required />
            <x-admin.field name="url" label="URL" placeholder="Masukkan URL" required />
            <div class="flex items-center gap-2 pt-2">
                <x-admin.button type="submit" icon="plus">Tambahkan</x-admin.button>
                <x-admin.button href="{{ route('tech-images') }}" variant="ghost">Batal</x-admin.button>
            </div>
        </form>
    </div>
@endsection
