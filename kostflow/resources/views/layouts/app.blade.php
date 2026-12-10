{{--
    Layout halaman setelah login. Slot:
    - $title     : judul tab browser
    - $header    : judul halaman (H1)
    - $subtitle  : keterangan di bawah judul (opsional)
    - $actions   : tombol di kanan judul (opsional)
    Pemilik memakai sidebar, penghuni memakai navbar atas (sesuai Figma).
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title.' · ' : '' }}{{ config('app.name', 'KostFlow') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-900">
        @php
            $akun = Auth::user();
            $nama = $akun->penghuni?->nama_penghuni ?? $akun->username;
        @endphp

        <div x-data="{ menuOpen: false }" @class(['min-h-screen', 'lg:flex' => $akun->isPemilik()])>
            @if ($akun->isPemilik())
                @include('layouts.sidebar')
            @else
                @include('layouts.navbar-penghuni')
            @endif

            <div class="flex-1 min-w-0">
                @if ($akun->isPemilik())
                    <header class="sticky top-0 z-20 h-16 sm:h-20 border-b border-slate-200 bg-white px-4 sm:px-8 flex items-center gap-3">
                        <button type="button" @click="menuOpen = true" class="lg:hidden p-2 -ms-2 rounded-md text-slate-500 hover:bg-slate-100" aria-label="Buka menu">
                            <x-icon name="menu" class="h-6 w-6" />
                        </button>
                        <div class="ms-auto flex items-center gap-3">
                            <div class="text-right leading-tight">
                                <div class="text-sm font-semibold text-slate-900">{{ $nama }}</div>
                                <div class="text-xs text-slate-500">Pemilik Kos</div>
                            </div>
                            <span class="grid h-10 w-10 place-items-center rounded-full bg-teal-50 font-semibold text-teal-700 ring-1 ring-teal-100" aria-hidden="true">
                                {{ Str::upper(Str::substr($nama, 0, 1)) }}
                            </span>
                        </div>
                    </header>
                @endif

                <main @class([
                    'px-4 py-6 sm:px-8 sm:py-8',
                    'mx-auto max-w-6xl' => ! $akun->isPemilik(),
                ])>
                    @isset($header)
                        <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <h1 class="text-2xl font-bold text-slate-900">{{ $header }}</h1>
                                @isset($subtitle)
                                    <p class="mt-1 text-sm text-slate-500">{{ $subtitle }}</p>
                                @endisset
                            </div>
                            @isset($actions)
                                <div class="flex flex-wrap gap-3">{{ $actions }}</div>
                            @endisset
                        </div>
                    @endisset

                    @if (session('success'))
                        <x-alert type="success" class="mb-6">{{ session('success') }}</x-alert>
                    @endif
                    @if (session('error'))
                        <x-alert type="error" class="mb-6">{{ session('error') }}</x-alert>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
