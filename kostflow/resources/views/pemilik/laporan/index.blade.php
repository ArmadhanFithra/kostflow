<x-app-layout>
    <x-slot name="title">Laporan</x-slot>
    <x-slot name="header">Laporan & Rekapitulasi Keuangan</x-slot>
    <x-slot name="subtitle">Ringkasan pemasukan, hunian, dan transaksi kamar KostFlow.</x-slot>
    @if ($ringkasan)
        <x-slot name="actions">
            <a href="{{ route('pemilik.laporan.excel', ['periode' => $periode]) }}"><x-secondary-button type="button">Ekspor Excel (.xlsx)</x-secondary-button></a>
            <a href="{{ route('pemilik.laporan.pdf', ['periode' => $periode]) }}"><x-primary-button type="button">Cetak Laporan (PDF)</x-primary-button></a>
        </x-slot>
    @endif

    <x-card class="mb-6 p-5">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div>
                <x-input-label for="periode" value="Periode Bulan" class="text-xs uppercase tracking-wide text-slate-500" />
                <x-text-input id="periode" name="periode" type="month" class="mt-1.5" :value="$periode" />
            </div>
            <x-secondary-button type="submit">Terapkan</x-secondary-button>
        </form>
        <x-input-error :messages="$errors->get('periode')" class="mt-2" />
    </x-card>

    @if (! $ringkasan)
        <x-card class="p-10 text-center text-slate-500">Data laporan kosong untuk periode {{ nama_periode($periode) }}.</x-card>
    @else
        <div class="grid gap-6 md:grid-cols-3">
            <x-card class="p-6">
                <p class="text-sm text-slate-500">Total Pemasukan</p>
                <p class="mt-1 text-3xl font-bold text-slate-900">{{ rupiah($ringkasan->total_pemasukan_terverifikasi) }}</p>
                <p class="mt-1 text-xs italic text-slate-400">Bulan {{ nama_periode($periode) }} (terverifikasi)</p>
            </x-card>
            <x-card class="p-6">
                <p class="text-sm text-slate-500">Tingkat Hunian</p>
                <p class="mt-1 text-3xl font-bold text-slate-900">{{ $hunian }}%</p>
                <div class="mt-3 h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-teal-600" style="width: {{ $hunian }}%"></div></div>
                <p class="mt-1 text-xs italic text-slate-400">{{ $kamarTerisi }}/{{ $kamarDisewakan }} kamar terisi (saat ini)</p>
            </x-card>
            <x-card class="p-6">
                <p class="text-sm text-slate-500">Sisa Tagihan Belum Terbayar</p>
                <p class="mt-1 text-3xl font-bold {{ $ringkasan->total_sisa_tagihan > 0 ? 'text-red-600' : 'text-slate-900' }}">{{ rupiah($ringkasan->total_sisa_tagihan) }}</p>
                <p class="mt-1 text-xs italic text-slate-400">dari {{ $ringkasan->jumlah_tagihan }} tagihan senilai {{ rupiah($ringkasan->total_nilai_tagihan) }}</p>
            </x-card>
        </div>

        <x-card title="Rincian Transaksi" class="mt-6">
            <x-table>
                <x-slot name="head"><th>Tanggal</th><th>Kode Invoice</th><th>Kamar</th><th>Penghuni</th><th>Metode</th><th class="text-right">Nominal</th></x-slot>
                @forelse ($transaksi as $b)
                    <tr>
                        <td class="whitespace-nowrap">{{ $b->tanggal_bayar?->translatedFormat('d M Y') }}</td>
                        <td><a href="{{ route('pemilik.tagihan.edit', $b->tagihan) }}" class="text-teal-700 hover:underline">{{ $b->tagihan->kode_tagihan }}</a></td>
                        <td class="font-semibold text-slate-900">Kamar {{ $b->tagihan->kamar?->nomor_kamar }}</td>
                        <td>{{ $b->tagihan->penghuni?->nama_penghuni }}</td>
                        <td>{{ ucfirst($b->metode_pembayaran) }}</td>
                        <td class="text-right font-semibold">{{ rupiah($b->nominal) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-slate-500">Belum ada pembayaran terverifikasi di periode ini.</td></tr>
                @endforelse
                @if ($transaksi->isNotEmpty())
                    <tr class="bg-slate-50">
                        <td colspan="5" class="text-right font-bold text-slate-900">TOTAL</td>
                        <td class="text-right text-lg font-bold text-teal-600">{{ rupiah($transaksi->sum('nominal')) }}</td>
                    </tr>
                @endif
            </x-table>
        </x-card>
    @endif
</x-app-layout>
