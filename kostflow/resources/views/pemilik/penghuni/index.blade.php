<x-app-layout>
    <x-slot name="title">Data Penghuni</x-slot>
    <x-slot name="header">Data Penghuni</x-slot>
    <x-slot name="subtitle">Daftar penghuni kos beserta kamar dan akun loginnya.</x-slot>
    <x-slot name="actions">
        <a href="{{ route('pemilik.penghuni.create') }}"><x-primary-button type="button">+ Tambah Penghuni</x-primary-button></a>
    </x-slot>

    <x-card>
        <x-slot name="actions">
            <form method="GET" class="flex items-center gap-2 text-sm">
                <label for="status" class="text-slate-500">Status</label>
                <x-select id="status" name="status" onchange="this.form.submit()">
                    @foreach (['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif', 'semua' => 'Semua'] as $nilai => $label)
                        <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $label }}</option>
                    @endforeach
                </x-select>
            </form>
        </x-slot>

        <x-table>
            <x-slot name="head">
                <th>Nama</th><th>Kamar</th><th>WhatsApp</th><th>Username</th><th>Tgl. Masuk</th><th>Status</th><th class="text-right">Aksi</th>
            </x-slot>
            @forelse ($daftarPenghuni as $p)
                <tr>
                    <td class="font-semibold text-slate-900">{{ $p->nama_penghuni }}</td>
                    <td>{{ $p->kamar?->nomor_kamar ?? '-' }}</td>
                    <td>{{ $p->no_whatsapp }}</td>
                    <td>{{ $p->akun?->username ?? '-' }}</td>
                    <td>{{ $p->tanggal_masuk?->format('d/m/Y') ?? '-' }}</td>
                    <td><x-badge :status="$p->status_penghuni" /></td>
                    <td class="whitespace-nowrap text-right">
                        <a href="{{ route('pemilik.penghuni.edit', $p) }}" class="font-medium text-teal-700 hover:underline">Ubah</a>
                        @if ($p->status_penghuni === 'aktif')
                            <a href="{{ route('pemilik.penghuni.form-pindah', $p) }}" class="ms-4 font-medium text-teal-700 hover:underline">Pindah</a>
                            <a href="{{ route('pemilik.penghuni.form-keluar', $p) }}" class="ms-4 font-medium text-amber-700 hover:underline">Keluar</a>
                            <form method="POST" action="{{ route('pemilik.penghuni.destroy', $p) }}" class="ms-4 inline"
                                  onsubmit="return confirm('Hapus {{ $p->nama_penghuni }}? Jika sudah punya tagihan, penghuni akan dinonaktifkan dan akses login dicabut.')">
                                @csrf @method('DELETE')
                                <button class="font-medium text-red-600 hover:underline">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-slate-500">Belum ada data penghuni.</td></tr>
            @endforelse
        </x-table>
    </x-card>
</x-app-layout>
