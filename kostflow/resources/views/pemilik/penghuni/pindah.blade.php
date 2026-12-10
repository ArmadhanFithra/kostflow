<x-app-layout>
    <x-slot name="title">Pindah Kamar</x-slot>
    <x-slot name="header">Pindah Kamar Penghuni</x-slot>

    <x-card class="max-w-lg">
        <form method="POST" action="{{ route('pemilik.penghuni.pindah', $penghuni) }}" class="space-y-5 p-6 sm:p-8">
            @csrf
            <div class="flex items-center justify-between rounded-xl bg-slate-50 p-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Penghuni Aktif</p>
                    <p class="font-semibold">{{ $penghuni->nama_penghuni }}</p>
                </div>
                <div class="text-right text-sm">
                    <p class="text-slate-500">Kamar {{ $penghuni->kamar?->nomor_kamar ?? '-' }}</p>
                    <p class="font-semibold text-teal-700">{{ rupiah($penghuni->kamar?->tarif_kamar) }}</p>
                </div>
            </div>

            <div>
                <x-input-label for="id_kamar" value="Kamar Tujuan" />
                <x-select id="id_kamar" name="id_kamar" class="mt-1.5 block w-full" required>
                    <option value="">— Pilih kamar —</option>
                    @foreach ($daftarKamar as $k)
                        <option value="{{ $k->id_kamar }}" @selected(old('id_kamar') == $k->id_kamar)>
                            Kamar {{ $k->nomor_kamar }} - {{ $k->penghuni_aktif_count ? 'Terisi '.$k->penghuni_aktif_count.'/'.$k->kapasitas : 'Kosong' }} · {{ rupiah($k->tarif_kamar) }}
                        </option>
                    @endforeach
                </x-select>
                <x-input-error :messages="$errors->get('id_kamar')" class="mt-2" />
                @if ($daftarKamar->isEmpty())
                    <p class="mt-2 text-xs text-amber-700">Tidak ada kamar lain yang tersedia.</p>
                @endif
            </div>
            <p class="text-xs text-slate-500">Tarif sewa mengikuti kamar baru mulai tagihan bulan berikutnya. Tagihan yang sudah dibuat tidak berubah.</p>

            <div class="flex gap-3">
                <a href="{{ route('pemilik.penghuni.index') }}" class="flex-1"><x-secondary-button type="button" class="w-full">Batal</x-secondary-button></a>
                <x-primary-button class="flex-1 py-3">Konfirmasi Pindah</x-primary-button>
            </div>
        </form>
    </x-card>
</x-app-layout>
