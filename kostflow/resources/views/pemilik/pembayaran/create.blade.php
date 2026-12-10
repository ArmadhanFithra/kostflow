<x-app-layout>
    <x-slot name="title">Catat Pembayaran</x-slot>
    <x-slot name="header">Catat Pembayaran Tunai / Cicilan</x-slot>

    <x-card class="max-w-xl">
        <form method="POST" action="{{ route('pemilik.pembayaran.store') }}" class="space-y-5 p-6 sm:p-8"
              x-data="{ jenis: @js(old('jenis', 'lunas')), sisa: 0 }"
              x-init="sisa = Number($refs.tagihan.selectedOptions[0]?.dataset.sisa ?? 0)">
            @csrf
            <div>
                <x-input-label for="id_tagihan" value="Pilih Tagihan" />
                <x-select id="id_tagihan" name="id_tagihan" x-ref="tagihan" class="mt-1.5 block w-full" required
                          @change="sisa = Number($event.target.selectedOptions[0]?.dataset.sisa ?? 0)">
                    <option value="" data-sisa="0">— Pilih tagihan —</option>
                    @foreach ($daftarTagihan as $t)
                        <option value="{{ $t->id_tagihan }}" data-sisa="{{ (int) $t->sisa_tagihan }}" @selected(old('id_tagihan', $dipilih) == $t->id_tagihan)>
                            {{ $t->kode_tagihan }} - {{ $t->penghuni?->nama_penghuni }} (Kamar {{ $t->kamar?->nomor_kamar }})
                        </option>
                    @endforeach
                </x-select>
                <x-input-error :messages="$errors->get('id_tagihan')" class="mt-2" />
            </div>

            <fieldset class="flex gap-6 text-sm">
                <legend class="sr-only">Jenis pembayaran</legend>
                <label class="flex items-center gap-2"><input type="radio" name="jenis" value="lunas" x-model="jenis" class="text-teal-600 focus:ring-teal-600"> Lunas Penuh</label>
                <label class="flex items-center gap-2"><input type="radio" name="jenis" value="cicilan" x-model="jenis" class="text-teal-600 focus:ring-teal-600"> Cicilan Bertahap</label>
            </fieldset>

            <div x-show="jenis === 'cicilan'">
                <x-input-label for="nominal" value="Nominal Pembayaran (Rp)" />
                <x-text-input id="nominal" name="nominal" type="number" min="1" class="mt-1.5 block w-full" :value="old('nominal')" />
                <x-input-error :messages="$errors->get('nominal')" class="mt-2" />
            </div>
            <p class="text-sm text-teal-700" x-show="sisa > 0">Sisa Tagihan: Rp <span x-text="sisa.toLocaleString('id-ID')"></span></p>

            <x-primary-button class="w-full py-3">Simpan Pembayaran</x-primary-button>
        </form>
    </x-card>
</x-app-layout>
