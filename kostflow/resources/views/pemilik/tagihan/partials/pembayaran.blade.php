<x-card title="Riwayat Pembayaran">
    @if (! in_array($tagihan->status_tagihan, ['lunas', 'menunggu_verifikasi']))
        <x-slot name="actions">
            <a href="{{ route('pemilik.pembayaran.create', ['tagihan' => $tagihan->id_tagihan]) }}"><x-secondary-button type="button">+ Catat Pembayaran</x-secondary-button></a>
        </x-slot>
    @endif
    <x-table>
        <x-slot name="head"><th>Tanggal</th><th>Metode</th><th>Nominal</th><th>Status</th></x-slot>
        @forelse ($tagihan->pembayaran->sortByDesc('id_pembayaran') as $b)
            <tr>
                <td>{{ $b->tanggal_bayar?->format('d/m/Y H:i') }}</td>
                <td>
                    {{ ucfirst($b->metode_pembayaran) }}
                    @if ($b->file_bukti)<a href="{{ route('bukti', $b) }}" target="_blank" class="block text-xs text-teal-700 hover:underline">Lihat bukti</a>@endif
                </td>
                <td>{{ rupiah($b->nominal) }}</td>
                <td>
                    @if ($b->status_verifikasi === 'menunggu_verifikasi')
                        <a href="{{ route('pemilik.pembayaran.verifikasi', $b) }}"><x-badge :status="$b->status_verifikasi" /></a>
                    @else
                        <x-badge :status="$b->status_verifikasi" />
                    @endif
                    @if ($b->alasan_penolakan)<span class="block text-xs text-red-600">{{ $b->alasan_penolakan }}</span>@endif
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-slate-500">Belum ada pembayaran.</td></tr>
        @endforelse
    </x-table>
</x-card>
