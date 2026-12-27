@extends('layouts.admin')

@section('title', 'Tentang Saya')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="section-label">Profil</p>
            <h2 class="text-2xl font-bold text-ink">Tentang Saya</h2>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Form profil --}}
        <form action="{{ route('about.update') }}" method="POST" enctype="multipart/form-data" class="lg:col-span-2 bento-card p-6 space-y-5">
            @csrf
            @method('PUT')

            @if($user->avatar)
                <div class="flex items-center gap-4">
                    <img src="{{ asset('storage/avatar/' . $user->avatar) }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-2xl object-cover border border-line" loading="lazy">
                    @if($user->favicon)
                        <img src="{{ asset('storage/favicon/' . $user->favicon) }}" alt="Favicon" class="w-12 h-12 rounded-lg object-contain border border-line" loading="lazy">
                    @endif
                </div>
            @endif

            <x-admin.image-cropper name="avatar" ratio="1/1" label="Avatar" hint="Ukuran 1:1." max-width="800" :current="$user->avatar ? asset('storage/avatar/' . $user->avatar) : ''" />
            <x-admin.image-cropper name="favicon" ratio="1/1" label="Favicon" hint="Ukuran 1:1." max-width="800" :current="$user->favicon ? asset('storage/favicon/' . $user->favicon) : ''" />
            <x-admin.field name="about" type="textarea" label="Tentang Saya" :value="$user->about" rows="5" />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-admin.field name="name" label="Nama Lengkap" :value="$user->name" required />
                <x-admin.field name="birthdate" label="Tanggal Lahir" :value="$user->birthdate" />
                <x-admin.field name="email" type="email" label="Email" :value="$user->email" required />
                <x-admin.field name="whatsapp" label="WhatsApp" :value="$user->whatsapp" />
                <x-admin.field name="facebook" label="ID Facebook" :value="$user->facebook" />
                <x-admin.field name="instagram" label="Instagram" :value="$user->instagram" />
                <x-admin.field name="github" label="GitHub" :value="$user->github" />
                <x-admin.field name="linkedin" label="LinkedIn" :value="$user->linkedin" />
                <x-admin.field name="address" label="Alamat" :value="$user->address" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2 border-t border-line">
                <x-admin.field name="old_password" type="password" label="Password Lama" placeholder="Isi hanya jika ingin ganti password" />
                <x-admin.field name="new_password" type="password" label="Password Baru" placeholder="Isi hanya jika ingin ganti password" />
            </div>

            <div class="pt-2">
                <x-admin.button type="submit" icon="check">Perbarui Profil</x-admin.button>
            </div>
        </form>

        {{-- Storage link --}}
        <div class="bento-card p-6 h-fit">
            <h3 class="text-base font-semibold text-ink mb-2">Storage Link</h3>
            <p class="text-sm text-ink-soft mb-4">Aktifkan symlink storage agar gambar dapat diakses publik.</p>
            <x-admin.button href="{{ route('storage-link') }}" variant="danger" icon="link">Aktifkan Storage Link</x-admin.button>
        </div>
    </div>
@endsection
