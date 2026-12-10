<x-app-layout>
    <x-slot name="title">Pembayaran</x-slot>
    <x-slot name="header">Pembayaran</x-slot>
    <x-slot name="subtitle">Kelola dan pantau status pembayaran penghuni.</x-slot>

    <x-card title="Kelola Pembayaran & Tenggat">
        <x-slot name="actions">
            <a href="{{ route('pemilik.pembayaran.create') }}"><x-primary-button type="button">+ Catat Pembayaran Tunai</x-primary-button></a>
        </x-slot>

        <nav class="flex flex-wrap gap-2 border-b border-slate-100 px-6 py-4 text-xs font-medium" aria-label="Filter status">
            @foreach (['' => 'Semua Status', 'menunggu_verifikasi' => 'Menunggu Verifikasi', 'belum_bayar' => 'Belum Lunas', 'cicilan' => 'Cicilan', 'tertunggak' => 'Tertunggak', 'ditolak' => 'Ditolak', 'lunas' => 'Lunas'] as $nilai => $label)
                <a href="{{ route('pemilik.pembayaran.index', array_filter(['status' => $nilai])) }}"
                   @class(['rounded-full border px-4 py-1.5', 'border-teal-600 bg-teal-600 text-white' => $status == $nilai, 'border-slate-200 text-slate-600 hover:border-teal-600' => $status != $nilai])>{{ $label }}</a>
            @endforeach
        </nav>

        <x-table>
            <x-slot name="head"><th>No. Invoice</th><th>Penghuni</th><th>Kamar</th><th>Nominal</th><th>Tenggat</th><th>Status</th><th class="text-right">Aksi</th></x-slot>
            @forelse ($daftarTagihan as $t)
                @php $menunggu = $t->pembayaran->firstWhere('status_verifikasi', 'menunggu_verifikasi'); @endphp
                <tr>
                    <td class="font-medium text-slate-900">{{ $t->kode_tagihan }}</td>
                    <td>{{ $t->penghuni?->nama_penghuni }}</td>
                    <td>Kamar {{ $t->kamar?->nomor_kamar }}</td>
                    <td class="font-semibold">{{ rupiah($t->total_tagihan) }}
                        @if ($t->sisa_tagihan > 0 && $t->sisa_tagihan < $t->total_tagihan)<span class="block text-xs font-normal text-slate-500">sisa {{ rupiah($t->sisa_tagihan) }}</span>@endif
                    </td>
                    <td>{{ $t->tanggal_jatuh_tempo?->translatedFormat('d M Y') ?? '-' }}</td>
                    <td><x-badge :status="$t->status_tagihan" /></td>
                    <td class="text-right">
                        @if ($menunggu)
                            <a href="{{ route('pemilik.pembayaran.verifikasi', $menunggu) }}"><x-primary-button type="button" class="!px-4 !py-2 text-xs">Verifikasi</x-primary-button></a>
                        @else
                            <a href="{{ route('pemilik.tagihan.edit', $t) }}"><x-secondary-button type="button" class="!px-4 !py-2 text-xs">Detail</x-secondary-button></a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-slate-500">Tidak ada tagihan dengan status ini.</td></tr>
            @endforelse
        </x-table>
        @if ($daftarTagihan->hasPages())<div class="border-t border-slate-100 px-6 py-4">{{ $daftarTagihan->links() }}</div>@endif
    </x-card>
</x-app-layout>
