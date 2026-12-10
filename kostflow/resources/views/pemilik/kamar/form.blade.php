@php $ubah = $kamar->exists; $adaPenghuni = $ubah && $kamar->penghuniAktif()->exists(); @endphp
<x-app-layout>
    <x-slot name="title">{{ $ubah ? 'Ubah' : 'Tambah' }} Kamar</x-slot>
    <x-slot name="header">{{ $ubah ? 'Ubah Kamar '.$kamar->nomor_kamar : 'Tambah Kamar' }}</x-slot>

    <x-card class="max-w-2xl p-6 sm:p-8">
        <form method="POST" action="{{ $ubah ? route('pemilik.kamar.update', $kamar) : route('pemilik.kamar.store') }}" class="grid gap-5 sm:grid-cols-2">
            @csrf
            @if ($ubah) @method('PUT') @endif

            <div>
                <x-input-label for="nomor_kamar" value="Nomor Kamar" />
                <x-text-input id="nomor_kamar" name="nomor_kamar" class="mt-1.5 block w-full" :value="old('nomor_kamar', $kamar->nomor_kamar)" required autofocus />
                <x-input-error :messages="$errors->get('nomor_kamar')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="tipe_kamar" value="Tipe Kamar" />
                <x-text-input id="tipe_kamar" name="tipe_kamar" class="mt-1.5 block w-full" :value="old('tipe_kamar', $kamar->tipe_kamar)" required placeholder="Sendiri / Berdua" />
                <x-input-error :messages="$errors->get('tipe_kamar')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="tarif_kamar" value="Tarif per Bulan (Rp)" />
                <x-text-input id="tarif_kamar" name="tarif_kamar" type="number" min="1" step="1000" class="mt-1.5 block w-full"
                              :value="old('tarif_kamar', $kamar->tarif_kamar ? (int) $kamar->tarif_kamar : null)" required />
                <x-input-error :messages="$errors->get('tarif_kamar')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="kapasitas" value="Kapasitas (orang)" />
                <x-text-input id="kapasitas" name="kapasitas" type="number" min="1" max="10" class="mt-1.5 block w-full" :value="old('kapasitas', $kamar->kapasitas)" required />
                <x-input-error :messages="$errors->get('kapasitas')" class="mt-2" />
            </div>
            <div class="sm:col-span-2">
                <x-input-label for="status_kamar" value="Status" />
                @if ($adaPenghuni)
                    <p class="mt-1.5 text-sm text-slate-600"><x-badge status="terisi" /> Status mengikuti penghuni aktif di kamar ini.</p>
                @else
                    <x-select id="status_kamar" name="status_kamar" class="mt-1.5 block w-full">
                        <option value="kosong">Aktif (kosong, bisa ditempati)</option>
                        <option value="nonaktif" @selected(old('status_kamar', $kamar->status_kamar) === 'nonaktif')>Nonaktif (renovasi / tidak disewakan)</option>
                    </x-select>
                @endif
                <x-input-error :messages="$errors->get('status_kamar')" class="mt-2" />
            </div>

            <div class="flex justify-end gap-3 sm:col-span-2">
                <a href="{{ route('pemilik.kamar.index') }}"><x-secondary-button type="button">Batal</x-secondary-button></a>
                <x-primary-button>Simpan</x-primary-button>
            </div>
        </form>
    </x-card>
</x-app-layout>
