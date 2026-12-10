<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>
    <x-slot name="header">Dashboard</x-slot>
    <x-slot name="subtitle">Ringkasan kos hari ini.</x-slot>

    <div class="grid gap-6 sm:grid-cols-3">
        @foreach ([
            ['Total Kamar', $totalKamar, 'text-slate-900'],
            ['Kamar Terisi', $kamarTerisi, 'text-slate-900'],
            ['Pemasukan '.now()->locale('id')->translatedFormat('F Y'), 'Rp '.number_format($pemasukan, 0, ',', '.'), 'text-teal-600'],
        ] as [$label, $nilai, $warna])
            <x-card class="p-6">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-500">{{ $label }}</p>
                <p class="mt-2 text-3xl font-bold {{ $warna }}">{{ $nilai }}</p>
            </x-card>
        @endforeach
    </div>

    @if ($menunggu || $tertunggak || $keluhanBaru)
        <div class="mt-6 grid gap-4 sm:grid-cols-3">
            @if ($menunggu)
                <a href="{{ route('pemilik.pembayaran.index', ['status' => 'menunggu_verifikasi']) }}"
                   class="flex items-center gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 hover:bg-amber-100">
                    <x-icon name="pembayaran" class="h-5 w-5" /> {{ $menunggu }} bukti transfer menunggu verifikasi
                </a>
            @endif
            @if ($tertunggak)
                <a href="{{ route('pemilik.pembayaran.index', ['status' => 'tertunggak']) }}"
                   class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 hover:bg-red-100">
                    <x-icon name="alert" class="h-5 w-5" /> {{ $tertunggak }} tagihan tertunggak
                </a>
            @endif
            @if ($keluhanBaru)
                <a href="{{ route('pemilik.keluhan.index', ['status' => 'menunggu']) }}"
                   class="flex items-center gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 hover:bg-amber-100">
                    <x-icon name="keluhan" class="h-5 w-5" /> {{ $keluhanBaru }} keluhan baru menunggu tanggapan
                </a>
            @endif
        </div>
    @endif
</x-app-layout>
