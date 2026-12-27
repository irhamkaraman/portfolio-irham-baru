@extends('layouts.admin')

@section('title', 'Tambah Portfolio')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="section-label">Portfolio</p>
            <h2 class="text-2xl font-bold text-ink">Buat Portfolio Baru</h2>
        </div>
        <x-admin.button href="{{ route('portfolio') }}" variant="ghost" icon="arrow-left" size="sm">Kembali</x-admin.button>
    </div>

    <div class="max-w-2xl">
        <form action="{{ route('portfolio.store') }}" method="POST" enctype="multipart/form-data" class="bento-card p-6 space-y-5">
            @csrf

            <x-admin.image-cropper name="image" ratio="4/3" label="Gambar" hint="Ukuran gambar 4:3 (disarankan)." max-width="1600" required />

            <x-admin.field name="title" label="Judul" placeholder="Masukkan judul portfolio" required />

            <x-admin.field name="url" label="URL" placeholder="Masukkan URL project atau portfolio" />

            <div class="space-y-1.5">
                <label for="category" class="block text-sm font-medium text-ink">Kategori</label>
                @if(count($categories) === 0)
                    <p class="text-sm text-red-600">Kategori belum tersedia. Buat kategori dulu.</p>
                    <select id="category" name="category" disabled class="field-input w-full opacity-50">
                        <option value="">Pilih Kategori</option>
                    </select>
                @else
                    <select id="category" name="category" class="field-input w-full">
                        <option value="">Pilih Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                @endif
                @error('category')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-2 pt-2">
                <x-admin.button type="submit" icon="plus">Tambahkan</x-admin.button>
                <x-admin.button href="{{ route('portfolio') }}" variant="ghost">Batal</x-admin.button>
            </div>
        </form>
    </div>
@endsection
