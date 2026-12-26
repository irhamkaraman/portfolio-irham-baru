@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="section-label">Kategori</p>
            <h2 class="text-2xl font-bold text-ink">Buat Kategori Baru</h2>
        </div>
        <x-admin.button href="{{ route('category') }}" variant="ghost" icon="arrow-left" size="sm">Kembali</x-admin.button>
    </div>

    <div class="max-w-2xl">
        <form action="{{ route('category.store') }}" method="POST" class="bento-card p-6 space-y-5">
            @csrf
            <x-admin.field name="name" label="Nama" placeholder="Masukkan kategori baru" required />
            <div class="flex items-center gap-2 pt-2">
                <x-admin.button type="submit" icon="plus">Tambahkan</x-admin.button>
                <x-admin.button href="{{ route('category') }}" variant="ghost">Batal</x-admin.button>
            </div>
        </form>
    </div>
@endsection
