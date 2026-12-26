@extends('layouts.admin')

@section('title', 'Edit Pendidikan')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="section-label">Resume</p>
            <h2 class="text-2xl font-bold text-ink">Edit Riwayat Pendidikan</h2>
        </div>
        <x-admin.button href="{{ route('education') }}" variant="ghost" icon="arrow-left" size="sm">Kembali</x-admin.button>
    </div>

    <div class="max-w-2xl">
        <form action="{{ route('education.update', $education->id) }}" method="POST" class="bento-card p-6 space-y-5">
            @csrf
            @method('PUT')
            <x-admin.field name="school" label="Instansi" :value="$education->school" required />
            <div class="grid grid-cols-2 gap-5">
                <x-admin.field name="start_date" type="number" label="Tahun Awal" :value="$education->start_date" required />
                <x-admin.field name="end_date" type="number" label="Tahun Akhir" :value="$education->end_date" required />
            </div>
            <x-admin.field name="description" type="textarea" label="Deskripsi" :value="$education->description" rows="4" required />
            <div class="flex items-center gap-2 pt-2">
                <x-admin.button type="submit" icon="check">Perbarui</x-admin.button>
                <x-admin.button href="{{ route('education') }}" variant="ghost">Batal</x-admin.button>
            </div>
        </form>
    </div>
@endsection
