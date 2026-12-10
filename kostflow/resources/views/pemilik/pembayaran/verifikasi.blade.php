@php $t = $pembayaran->tagihan; $pdf = Str::endsWith(Str::lower($pembayaran->file_bukti ?? ''), '.pdf'); @endphp
<x-app-layout>
    <x-slot name="title">Verifikasi {{ $t->kode_tagihan }}</x-slot>
    <x-slot name="header">Verifikasi Bukti Transfer — {{ $t->kode_tagihan }}</x-slot>

    <x-card class="max-w-2xl">
        <form method="POST" action="{{ route('pemilik.pembayaran.putuskan', $pembayaran) }}" class="space-y-6 p-6 sm:p-8">
            @csrf
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm text-slate-500">Penghuni</p>
                    <p class="font-semibold">{{ $t->penghuni?->nama_penghuni }} (Kamar {{ $t->kamar?->nomor_kamar }})</p>
                    <p class="text-xs text-slate-500">{{ nama_periode($t->periode) }} · dikirim {{ $pembayaran->tanggal_bayar?->format('d/m/Y H:i') }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-slate-500">Nominal</p>
                    <p class="text-2xl font-bold text-teal-600">{{ rupiah($pembayaran->nominal) }}</p>
                </div>
            </div>

            <div>
                <p class="text-sm text-slate-500">Catatan Pengirim</p>
                <p class="mt-1.5 rounded-lg bg-slate-50 px-4 py-3">{{ $pembayaran->catatan_transfer ?: '-' }}</p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Bukti Transfer</p>
                <a href="{{ route('bukti', $pembayaran) }}" target="_blank" rel="noopener"
                   class="mt-1.5 block overflow-hidden rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 text-center hover:border-teal-500">
                    @if ($pdf)
                        <span class="block px-6 py-10 text-sm font-medium text-teal-700">Buka bukti (PDF) di tab baru</span>
                    @else
                        <img src="{{ route('bukti', $pembayaran) }}" alt="Bukti transfer {{ $t->kode_tagihan }}" class="mx-auto max-h-96">
                        <span class="block py-2 text-xs text-slate-500">Klik untuk memperbesar gambar</span>
                    @endif
                </a>
            </div>

            <div>
                <x-input-label for="alasan_penolakan">Alasan Penolakan <span class="text-xs text-red-600">(wajib jika ditolak)</span></x-input-label>
                <textarea id="alasan_penolakan" name="alasan_penolakan" rows="3" placeholder="Contoh: Bukti transfer tidak terbaca atau nominal tidak sesuai..."
                          class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600">{{ old('alasan_penolakan') }}</textarea>
                <x-input-error :messages="$errors->get('alasan_penolakan')" class="mt-2" />
            </div>

            <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 pt-6">
                <a href="{{ route('pemilik.pembayaran.index') }}" class="me-auto self-center text-sm text-slate-500 hover:underline">Kembali</a>
                <button name="keputusan" value="tolak" class="rounded-lg border border-red-600 px-5 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50">Tolak Verifikasi</button>
                <x-primary-button name="keputusan" value="setuju">Setujui Pembayaran</x-primary-button>
            </div>
        </form>
    </x-card>
</x-app-layout>
