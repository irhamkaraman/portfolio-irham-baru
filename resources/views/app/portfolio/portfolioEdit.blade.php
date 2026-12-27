@extends('layouts.admin')

@section('title', 'Edit Portfolio')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="section-label">Portfolio</p>
            <h2 class="text-2xl font-bold text-ink">Edit Portfolio</h2>
        </div>
        <x-admin.button href="{{ route('portfolio') }}" variant="ghost" icon="arrow-left" size="sm">Kembali</x-admin.button>
    </div>

    <div class="max-w-2xl">
        <form action="{{ route('portfolio.update', $portfolio->id) }}" method="POST" enctype="multipart/form-data" class="bento-card p-6 space-y-5">
            @csrf
            @method('PUT')

            @if($portfolio->image)
                <div class="mb-2">
                    <p class="text-sm font-medium text-ink mb-2">Gambar saat ini</p>
                    <img src="{{ asset('storage/portfolio/' . $portfolio->image) }}" alt="{{ $portfolio->title }}" class="w-40 h-30 object-cover rounded-xl border border-line">
                </div>
            @endif

            <x-admin.image-cropper name="image" ratio="4/3" label="Gambar Baru" hint="Kosongkan jika tidak ingin mengganti. Ukuran 4:3." max-width="1600" :current="$portfolio->image ? asset('storage/portfolio/' . $portfolio->image) : ''" />

            <x-admin.field name="title" label="Judul" :value="$portfolio->title" required />

            <x-admin.field name="url" label="URL" :value="$portfolio->url" />

            <div class="space-y-1.5">
                <label for="category" class="block text-sm font-medium text-ink">Kategori</label>
                @if(count($categories) === 0)
                    <p class="text-sm text-red-600">Kategori belum tersedia.</p>
                    <select id="category" name="category" disabled class="field-input w-full opacity-50">
                        <option value="">Pilih Kategori</option>
                    </select>
                @else
                    <select id="category" name="category" class="field-input w-full">
                        <option value="">Pilih Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category', $portfolio->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                @endif
                @error('category')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-2 pt-2">
                <x-admin.button type="submit" icon="check">Perbarui</x-admin.button>
                <x-admin.button href="{{ route('portfolio') }}" variant="ghost">Batal</x-admin.button>
            </div>
        </form>
    </div>
@endsection
