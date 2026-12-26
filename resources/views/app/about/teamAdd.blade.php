@extends('layouts.admin')

@section('title', 'Tambah Tim')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="section-label">Tim</p>
            <h2 class="text-2xl font-bold text-ink">Buat Tim Baru</h2>
        </div>
        <x-admin.button href="{{ route('team') }}" variant="ghost" icon="arrow-left" size="sm">Kembali</x-admin.button>
    </div>

    <div class="max-w-2xl">
        <form action="{{ route('team.store') }}" method="POST" enctype="multipart/form-data" class="bento-card p-6 space-y-5">
            @csrf
            <x-admin.image-cropper name="avatar" ratio="1/1" label="Avatar" hint="Ukuran 1:1 (disarankan)." required />
            <x-admin.field name="name" label="Nama" placeholder="Masukkan nama" required />
            <x-admin.field name="description" type="textarea" label="Deskripsi" placeholder="Peran / deskripsi singkat" rows="4" required />
            <div class="flex items-center gap-2 pt-2">
                <x-admin.button type="submit" icon="plus">Tambahkan</x-admin.button>
                <x-admin.button href="{{ route('team') }}" variant="ghost">Batal</x-admin.button>
            </div>
        </form>
    </div>
@endsection
