<x-app-layout>
    <x-slot name="title">Proses Keluar</x-slot>
    <x-slot name="header">Proses Penghuni Keluar</x-slot>

    <x-card class="max-w-lg">
        <form method="POST" action="{{ route('pemilik.penghuni.keluar', $penghuni) }}" class="space-y-5 p-6 sm:p-8">
            @csrf
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-lg font-semibold">{{ $penghuni->nama_penghuni }}</p>
                    <p class="text-sm text-slate-500">Kamar {{ $penghuni->kamar?->nomor_kamar ?? '-' }}</p>
                </div>
                @if ($tunggakan->isEmpty())
                    <x-badge status="lunas">Tagihan Lunas</x-badge>
                @else
                    <x-badge status="tertunggak">Ada Tunggakan</x-badge>
                @endif
            </div>

            @if ($tunggakan->isNotEmpty())
                <x-alert type="error">
                    Masih ada tagihan belum lunas:
                    @foreach ($tunggakan as $t)
                        <a href="{{ route('pemilik.tagihan.edit', $t) }}" class="underline">{{ $t->kode_tagihan }}</a> ({{ rupiah($t->sisa_tagihan) }})@if (! $loop->last), @endif
                    @endforeach
                    . Selesaikan dulu sebelum proses keluar.
                </x-alert>
            @else
                <div>
                    <x-input-label for="tanggal_keluar" value="Tanggal Keluar" />
                    <x-text-input id="tanggal_keluar" name="tanggal_keluar" type="date" class="mt-1.5 block w-full" :value="old('tanggal_keluar', today()->format('Y-m-d'))" required />
                    <x-input-error :messages="$errors->get('tanggal_keluar')" class="mt-2" />
                </div>
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <x-input-label for="deposit_dikembalikan" value="Pengembalian Deposit (Rp)" />
                    <x-text-input id="deposit_dikembalikan" name="deposit_dikembalikan" type="number" min="0" class="mt-1.5 block w-full" :value="old('deposit_dikembalikan', 0)" />
                    <p class="mt-1.5 text-xs text-slate-500">Pastikan saldo deposit fisik telah dihitung.</p>
                    <x-input-error :messages="$errors->get('deposit_dikembalikan')" class="mt-2" />
                </div>
                <p class="text-xs text-slate-500">Setelah dikonfirmasi: status penghuni nonaktif, kamar dikosongkan, dan akses login dicabut.</p>
            @endif

            <div class="flex gap-3">
                <a href="{{ route('pemilik.penghuni.index') }}" class="flex-1"><x-secondary-button type="button" class="w-full">Batal</x-secondary-button></a>
                @if ($tunggakan->isEmpty())
                    <x-primary-button class="flex-1 py-3" onclick="return confirm('Proses keluar {{ $penghuni->nama_penghuni }}?')">Konfirmasi Keluar</x-primary-button>
                @endif
            </div>
        </form>
    </x-card>
</x-app-layout>
