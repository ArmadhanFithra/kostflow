<x-app-layout>
    <x-slot name="title">Profil</x-slot>
    <x-slot name="header">{{ $akun->isPemilik() ? 'Kelola Profil & Ubah Password' : 'Profil & Ubah Password' }}</x-slot>
    <x-slot name="subtitle">Kelola nomor WhatsApp dan keamanan akun Anda.</x-slot>

    {{-- Figma: pemilik bertumpuk, penghuni dua kolom --}}
    <div @class([
        'grid gap-6',
        'max-w-3xl' => $akun->isPemilik(),
        'lg:grid-cols-[2fr_3fr] lg:items-start' => ! $akun->isPemilik(),
    ])>
        @include('profile.partials.update-profile-information-form')
        @include('profile.partials.update-password-form')
    </div>
</x-app-layout>
