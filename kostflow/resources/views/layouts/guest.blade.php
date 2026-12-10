<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Login · {{ config('app.name', 'KostFlow') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-900">
        <div class="min-h-screen lg:grid lg:grid-cols-2">
            {{-- Panel kiri: identitas KostFlow (disembunyikan di HP) --}}
            <div class="relative hidden overflow-hidden bg-teal-600 lg:flex lg:flex-col lg:items-center lg:justify-center lg:px-12 text-center text-white">
                <div class="absolute -left-24 -top-24 h-72 w-72 rounded-full bg-teal-700/60" aria-hidden="true"></div>
                <div class="absolute -bottom-32 -right-24 h-96 w-96 rounded-full bg-teal-700/60" aria-hidden="true"></div>

                <div class="relative flex items-center gap-4">
                    <x-application-logo inverse class="h-16 w-16 text-teal-600" />
                    <span class="text-4xl font-bold">KostFlow</span>
                </div>
                <h2 class="relative mt-8 max-w-md text-3xl font-semibold leading-tight">Sistem Informasi Manajemen Kost</h2>
                <p class="relative mt-4 max-w-md text-teal-50">
                    Pantau tagihan bulanan, riwayat pembayaran, pengumuman, dan keluhan fasilitas kapan saja dan di mana saja.
                </p>
            </div>

            {{-- Panel kanan: form --}}
            <div class="flex min-h-screen items-center justify-center px-4 py-10 lg:min-h-0">
                <div class="w-full max-w-md">
                    <div class="mb-6 flex items-center justify-center gap-2 lg:hidden">
                        <x-application-logo class="h-10 w-10" />
                        <span class="text-2xl font-bold text-teal-700">KostFlow</span>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
