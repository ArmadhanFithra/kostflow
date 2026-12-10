@php
    // Menu penghuni sesuai Figma (Tenant Portal). Item muncul otomatis begitu route-nya dibuat.
    $menu = [
        ['penghuni.tagihan.index', 'Tagihan & Riwayat'],
        ['penghuni.pengumuman.index', 'Pengumuman'],
        ['penghuni.keluhan.index', 'Kirim Keluhan'],
        ['profile.edit', 'Profil'],
    ];
    $penghuni = Auth::user()->penghuni;
@endphp

<header class="sticky top-0 z-30 bg-teal-600 text-teal-50 shadow-sm">
    <div class="mx-auto flex h-16 max-w-7xl items-center gap-8 px-4 sm:px-8">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
            <x-application-logo inverse class="h-8 w-8 text-teal-600" />
            <span class="text-xl font-bold text-white">KostFlow</span>
        </a>

        <nav class="hidden h-full items-stretch gap-8 md:flex" aria-label="Menu utama">
            @foreach ($menu as [$route, $label])
                @if (Route::has($route))
                    @php $aktif = request()->routeIs(Str::endsWith($route, '.index') ? Str::beforeLast($route, '.').'.*' : $route); @endphp
                    <a href="{{ route($route) }}" @if ($aktif) aria-current="page" @endif
                       @class([
                           'flex items-center border-b-[3px] text-sm',
                           'border-white font-semibold text-white' => $aktif,
                           'border-transparent font-medium hover:text-white' => ! $aktif,
                       ])>{{ $label }}</a>
                @endif
            @endforeach
        </nav>

        {{-- Pil nama + kamar, klik untuk Logout --}}
        <div x-data="{ open: false }" class="relative ms-auto">
            <button type="button" @click="open = !open" @click.outside="open = false" :aria-expanded="open"
                    class="flex items-center gap-2 rounded-full bg-white/15 py-1.5 pe-4 ps-1.5 text-sm font-medium text-white ring-1 ring-white/20 hover:bg-white/25">
                <span class="grid h-7 w-7 place-items-center rounded-full bg-white text-xs font-bold text-teal-700" aria-hidden="true">
                    {{ Str::upper(Str::substr($penghuni?->nama_penghuni ?? Auth::user()->username, 0, 1)) }}
                </span>
                <span class="hidden sm:inline">{{ $penghuni?->nama_penghuni ?? Auth::user()->username }} - Kamar {{ $penghuni?->kamar?->nomor_kamar ?? '-' }}</span>
            </button>
            <div x-show="open" x-transition style="display: none;"
                 class="absolute right-0 mt-2 w-48 overflow-hidden rounded-lg bg-white py-1 text-sm text-slate-700 shadow-lg ring-1 ring-slate-200">
                @foreach ($menu as [$route, $label])
                    @if (Route::has($route))
                        <a href="{{ route($route) }}" class="block px-4 py-2 hover:bg-slate-50 md:hidden">{{ $label }}</a>
                    @endif
                @endforeach
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-2 px-4 py-2 text-left text-red-600 hover:bg-red-50">
                        <x-icon name="logout" class="h-4 w-4" /> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
