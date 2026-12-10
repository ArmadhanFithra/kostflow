<x-app-layout>
    <x-slot name="title">Data Kamar</x-slot>
    <x-slot name="header">Data Kamar</x-slot>
    <x-slot name="subtitle">Kelola nomor, tipe, tarif, dan status kamar kos.</x-slot>
    <x-slot name="actions">
        <a href="{{ route('pemilik.kamar.create') }}"><x-primary-button type="button">+ Tambah Kamar</x-primary-button></a>
    </x-slot>

    <x-card>
        <x-table>
            <x-slot name="head">
                <th>No. Kamar</th><th>Tipe</th><th>Tarif / Bulan</th><th>Penghuni</th><th>Status</th><th class="text-right">Aksi</th>
            </x-slot>
            @forelse ($daftarKamar as $kamar)
                <tr>
                    <td class="font-semibold text-slate-900">{{ $kamar->nomor_kamar }}</td>
                    <td>{{ $kamar->tipe_kamar }}</td>
                    <td>{{ rupiah($kamar->tarif_kamar) }}</td>
                    <td>
                        {{ $kamar->penghuniAktif->count() }}/{{ $kamar->kapasitas }}
                        <span class="block text-xs text-slate-500">{{ $kamar->penghuniAktif->pluck('nama_penghuni')->join(', ') }}</span>
                    </td>
                    <td><x-badge :status="$kamar->status_kamar" /></td>
                    <td class="whitespace-nowrap text-right">
                        <a href="{{ route('pemilik.kamar.edit', $kamar) }}" class="font-medium text-teal-700 hover:underline">Ubah</a>
                        <form method="POST" action="{{ route('pemilik.kamar.destroy', $kamar) }}" class="ms-4 inline"
                              onsubmit="return confirm('Hapus kamar {{ $kamar->nomor_kamar }}?')">
                            @csrf @method('DELETE')
                            <button class="font-medium text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-slate-500">Belum ada data kamar.</td></tr>
            @endforelse
        </x-table>
    </x-card>
</x-app-layout>
