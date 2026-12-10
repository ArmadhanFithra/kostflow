<x-app-layout>
    <x-slot name="title">Tagihan Bulanan</x-slot>
    <x-slot name="header">Tagihan Bulanan</x-slot>
    <x-slot name="subtitle">Periode {{ nama_periode($periode) }}</x-slot>
    <x-slot name="actions">
        <form method="POST" action="{{ route('pemilik.tagihan.store') }}" class="flex items-center gap-2"
              onsubmit="return confirm('Buat tagihan untuk semua penghuni aktif pada periode ini?')">
            @csrf
            <x-text-input type="month" name="periode" :value="$periode" required aria-label="Periode tagihan" />
            <x-primary-button>Buat Tagihan Periode Ini</x-primary-button>
        </form>
    </x-slot>
    <x-input-error :messages="$errors->get('periode')" class="mb-4" />

    <x-card>
        <x-slot name="actions">
            <form method="GET" class="flex flex-wrap items-center gap-2 text-sm">
                <x-text-input type="month" name="periode" :value="$periode" aria-label="Lihat periode" />
                <x-select name="status" aria-label="Status">
                    <option value="">Semua status</option>
                    @foreach (['belum_bayar', 'menunggu_verifikasi', 'cicilan', 'ditolak', 'tertunggak', 'lunas'] as $s)
                        <option value="{{ $s }}" @selected($status === $s)>{{ $s === 'belum_bayar' ? 'Belum Lunas' : Str::headline($s) }}</option>
                    @endforeach
                </x-select>
                <x-secondary-button type="submit">Tampilkan</x-secondary-button>
            </form>
        </x-slot>

        <x-table>
            <x-slot name="head">
                <th>Kode</th><th>Penghuni</th><th>Kamar</th><th>Total</th><th>Sisa</th><th>Jatuh Tempo</th><th>Status</th><th class="text-right">Aksi</th>
            </x-slot>
            @forelse ($daftarTagihan as $t)
                <tr>
                    <td class="font-mono text-xs">{{ $t->kode_tagihan }}</td>
                    <td class="font-semibold text-slate-900">{{ $t->penghuni?->nama_penghuni }}</td>
                    <td>{{ $t->kamar?->nomor_kamar }}</td>
                    <td>
                        {{ rupiah($t->total_tagihan) }}
                        @if ($t->biaya_utility > 0)<span class="block text-xs text-slate-500">+ utilitas {{ rupiah($t->biaya_utility) }}</span>@endif
                    </td>
                    <td>{{ rupiah($t->sisa_tagihan) }}</td>
                    <td>{{ $t->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}</td>
                    <td><x-badge :status="$t->status_tagihan" /></td>
                    <td class="text-right"><a href="{{ route('pemilik.tagihan.edit', $t) }}" class="font-medium text-teal-700 hover:underline">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-slate-500">Belum ada tagihan untuk periode ini.</td></tr>
            @endforelse
        </x-table>
    </x-card>
</x-app-layout>
