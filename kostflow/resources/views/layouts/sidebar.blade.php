@php
    // Menu pemilik sesuai Figma. Item muncul otomatis begitu route-nya dibuat di fase berikutnya.
    $menu = [
        ['pemilik.dashboard', 'Dashboard', 'home'],
        ['pemilik.kamar.index', 'Data Kamar', 'kamar'],
        ['pemilik.penghuni.index', 'Data Penghuni', 'users'],
        ['pemilik.tagihan.index', 'Tagihan Bulanan', 'tagihan'],
        ['pemilik.pembayaran.index', 'Pembayaran', 'pembayaran'],
        ['pemilik.pengumuman.index', 'Pengumuman', 'pengumuman'],
        ['pemilik.keluhan.index', 'Keluhan', 'keluhan'],
        ['pemilik.laporan.index', 'Laporan', 'laporan'],
        ['profile.edit', 'Profil', 'user'],
    ];
    // Catatan Temuan no. 7: notifikasi sederhana berupa jumlah bukti transfer / keluhan yang menunggu.
    $badge = [
        'pemilik.pembayaran.index' => \App\Models\Pembayaran::where('status_verifikasi', 'menunggu_verifikasi')->count(),
        'pemilik.keluhan.index' => \App\Models\Keluhan::where('status_keluhan', 'menunggu')->count(),
    ];
@endphp

{{-- Latar gelap saat sidebar terbuka di HP --}}
<div x-show="menuOpen" x-transition.opacity @click="menuOpen = false"
     class="fixed inset-0 z-30 bg-slate-900/50 lg:hidden" style="display: none;"></div>

<aside :class="menuOpen ? 'translate-x-0' : '-translate-x-full'"
       class="fixed inset-y-0 left-0 z-40 flex w-64 shrink-0 flex-col bg-teal-600 text-teal-50 transition-transform duration-200
              lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
    <div class="flex h-20 items-center gap-3 px-6">
        <x-application-logo inverse class="h-9 w-9 text-teal-600" />
        <span class="text-xl font-bold text-white">KostFlow</span>
        <button type="button" @click="menuOpen = false" class="ms-auto rounded p-1 hover:bg-white/10 lg:hidden" aria-label="Tutup menu">
            <x-icon name="x" class="h-5 w-5" />
        </button>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto px-4 py-2" aria-label="Menu utama">
        @foreach ($menu as [$route, $label, $icon])
            @if (Route::has($route))
                @php $aktif = request()->routeIs(Str::endsWith($route, '.index') ? Str::beforeLast($route, '.').'.*' : $route); @endphp
                <a href="{{ route($route) }}" @if ($aktif) aria-current="page" @endif
                   @class([
                       'flex items-center gap-3 rounded-lg px-4 py-3 text-sm',
                       'bg-white/20 font-semibold text-white' => $aktif,
                       'font-medium hover:bg-white/10 hover:text-white' => ! $aktif,
                   ])>
                    <x-icon :name="$icon" class="h-5 w-5 shrink-0" />
                    {{ $label }}
                    @if ($badge[$route] ?? 0)
                        <span class="ms-auto rounded-full bg-amber-400 px-2 py-0.5 text-xs font-bold text-slate-900" title="Perlu ditindaklanjuti">{{ $badge[$route] }}</span>
                    @endif
                </a>
            @endif
        @endforeach
    </nav>

    <form method="POST" action="{{ route('logout') }}" class="border-t border-white/15 p-4">
        @csrf
        <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium hover:bg-white/10 hover:text-white">
            <x-icon name="logout" class="h-5 w-5" />
            Logout
        </button>
    </form>
</aside>
