<x-app-layout>
    <x-slot name="title">Tagihan {{ $tagihan->kode_tagihan }}</x-slot>
    <x-slot name="header">Tagihan {{ $tagihan->kode_tagihan }}</x-slot>
    <x-slot name="subtitle">{{ $tagihan->penghuni?->nama_penghuni }} · Kamar {{ $tagihan->kamar?->nomor_kamar }} · {{ nama_periode($tagihan->periode) }}</x-slot>
    <x-slot name="actions"><x-badge :status="$tagihan->status_tagihan" class="text-sm" /></x-slot>

    <div class="grid gap-6 lg:grid-cols-2 lg:items-start">
        <x-card title="Rincian Tagihan" class="[&>div]:p-6">
            <form method="POST" action="{{ route('pemilik.tagihan.update', $tagihan) }}" class="space-y-5">
                @csrf @method('PUT')
                <div>
                    <x-input-label for="nominal_tagihan" value="Sewa Kamar (Rp)" />
                    <x-text-input id="nominal_tagihan" name="nominal_tagihan" type="number" min="1" class="mt-1.5 block w-full" :value="old('nominal_tagihan', (int) $tagihan->nominal_tagihan)" required />
                    <x-input-error :messages="$errors->get('nominal_tagihan')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="biaya_utility" value="Biaya Utilitas: listrik/air (Rp)" />
                    <x-text-input id="biaya_utility" name="biaya_utility" type="number" min="0" class="mt-1.5 block w-full" :value="old('biaya_utility', (int) $tagihan->biaya_utility)" />
                    <x-input-error :messages="$errors->get('biaya_utility')" class="mt-2" />
                </div>
                <dl class="grid grid-cols-2 gap-2 rounded-lg bg-slate-50 p-4 text-sm">
                    <dt class="text-slate-500">Total</dt><dd class="text-right font-semibold">{{ rupiah($tagihan->total_tagihan) }}</dd>
                    <dt class="text-slate-500">Sisa</dt><dd class="text-right font-semibold text-teal-700">{{ rupiah($tagihan->sisa_tagihan) }}</dd>
                    <dt class="text-slate-500">Jatuh tempo</dt><dd class="text-right">{{ $tagihan->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}</dd>
                </dl>
                <div class="flex justify-end gap-3">
                    <a href="{{ route('pemilik.tagihan.index', ['periode' => $tagihan->periode]) }}"><x-secondary-button type="button">Kembali</x-secondary-button></a>
                    <x-primary-button>Simpan & Hitung Ulang</x-primary-button>
                </div>
            </form>
        </x-card>

        @include('pemilik.tagihan.partials.pembayaran')
    </div>
</x-app-layout>
