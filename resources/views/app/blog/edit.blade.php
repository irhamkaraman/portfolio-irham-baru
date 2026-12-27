@extends('layouts.admin')

@section('title', 'Edit Blog')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="section-label">Blog</p>
            <h2 class="text-2xl font-bold text-ink">Edit Blog</h2>
        </div>
        <x-admin.button href="{{ route('blog') }}" variant="ghost" icon="arrow-left" size="sm">Kembali</x-admin.button>
    </div>

    <div class="max-w-2xl">
        <form action="{{ route('blog.update', $blog->id) }}" method="POST" enctype="multipart/form-data" class="bento-card p-6 space-y-5">
            @csrf
            @method('PUT')

            @if($blog->image)
                <div>
                    <p class="text-sm font-medium text-ink mb-2">Gambar saat ini</p>
                    <img src="{{ asset('storage/blogs/' . $blog->image) }}" alt="{{ $blog->title }}" class="w-44 h-30 object-cover rounded-xl border border-line">
                </div>
            @endif

            <x-admin.image-cropper name="image" ratio="3/2" label="Gambar Baru" hint="Kosongkan jika tidak ingin mengganti. Ukuran 3:2." max-width="1600" :current="$blog->image ? asset('storage/blogs/' . $blog->image) : ''" />

            <x-admin.field name="title" id="title" label="Judul" :value="$blog->title" required />

            <x-admin.slug-field name="slug" source="#title" :value="$blog->slug" />

            <x-admin.field name="description" type="textarea" label="Deskripsi" :value="$blog->description" rows="3" required />

            <x-admin.field name="content" type="textarea" label="Konten" :value="$blog->content" rows="8" />

            <x-admin.field name="published_at" type="date" label="Tanggal Publikasi" :value="old('published_at', $blog->published_at ? \Carbon\Carbon::parse($blog->published_at)->format('Y-m-d') : '')" required />

            <div class="flex items-center gap-2 pt-2">
                <x-admin.button type="submit" icon="check">Simpan Perubahan</x-admin.button>
                <x-admin.button href="{{ route('blog') }}" variant="ghost">Batal</x-admin.button>
            </div>
        </form>
    </div>
@endsection
