@extends('layouts.admin')

@section('title', 'Tambah Blog')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="section-label">Blog</p>
            <h2 class="text-2xl font-bold text-ink">Buat Blog Baru</h2>
        </div>
        <x-admin.button href="{{ route('blog') }}" variant="ghost" icon="arrow-left" size="sm">Kembali</x-admin.button>
    </div>

    <div class="max-w-2xl">
        <form action="{{ route('blog.store') }}" method="POST" enctype="multipart/form-data" class="bento-card p-6 space-y-5">
            @csrf
            <x-admin.image-cropper name="image" ratio="3/2" label="Gambar" hint="Ukuran gambar 3:2 (disarankan)." max-width="1600" required />
            <x-admin.field name="title" id="title" label="Judul" placeholder="Masukkan judul" required />
            <x-admin.slug-field name="slug" source="#title" />
            <x-admin.field name="description" type="textarea" label="Deskripsi" placeholder="Ringkasan singkat" rows="3" required />
            <x-admin.field name="content" type="textarea" label="Konten" placeholder="Isi artikel (HTML aman otomatis disanitasi)" rows="8" />
            <x-admin.field name="published_at" type="date" label="Tanggal Publikasi" required />
            <div class="flex items-center gap-2 pt-2">
                <x-admin.button type="submit" icon="plus">Tambahkan</x-admin.button>
                <x-admin.button href="{{ route('blog') }}" variant="ghost">Batal</x-admin.button>
            </div>
        </form>
    </div>
@endsection
