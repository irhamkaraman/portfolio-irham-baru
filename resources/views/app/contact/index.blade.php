@extends('layouts.admin')

@section('title', 'Pesan Masuk')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <p class="section-label">Inbox</p>
            <h2 class="text-2xl font-bold text-ink">Pesan Masuk</h2>
        </div>
    </div>

    <div class="bento-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wider text-ink-soft border-b border-line">
                        <th class="px-5 py-3 font-medium">Nama</th>
                        <th class="px-5 py-3 font-medium">Email</th>
                        <th class="px-5 py-3 font-medium">Pesan</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse ($contacts as $contact)
                        <tr class="hover:bg-frost/60 transition-colors">
                            <td class="px-5 py-4 font-medium text-ink">{{ $contact->name }}</td>
                            <td class="px-5 py-4">
                                <a href="mailto:{{ $contact->email }}" class="text-ice hover:underline">{{ $contact->email }}</a>
                            </td>
                            <td class="px-5 py-4 text-ink-soft max-w-md truncate">{{ $contact->message }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end">
                                    <x-admin.delete-modal id="contact-{{ $contact->id }}" :action="route('contact.delete', $contact->id)" :message="'Hapus pesan dari ' . chr(34) . $contact->name . chr(34) . '?'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center text-ink-soft">
                                <i data-lucide="inbox" class="w-8 h-8 mx-auto mb-2 opacity-50"></i>
                                <p>Tidak ada pesan masuk.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
