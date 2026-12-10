@php $ubah = $diubah->exists; @endphp
<x-app-layout>
    <x-slot name="title">Pengumuman</x-slot>
    <x-slot name="header">Kelola Pengumuman</x-slot>
    <x-slot name="subtitle">Buat dan atur pengumuman untuk seluruh penghuni kos.</x-slot>

    <div class="grid gap-6 lg:grid-cols-[2fr_3fr] lg:items-start">
        <x-card :title="$ubah ? 'Ubah Pengumuman' : 'Buat Pengumuman'">
            <form method="POST" action="{{ $ubah ? route('pemilik.pengumuman.update', $diubah) : route('pemilik.pengumuman.store') }}"
                  class="space-y-5 p-6" x-data="{ isi: @js(old('isi_pengumuman', $diubah->isi_pengumuman ?? '')) }">
                @csrf
                @if ($ubah) @method('PUT') @endif
                <div>
                    <x-input-label for="judul" value="Judul Pengumuman" />
                    <x-text-input id="judul" name="judul" class="mt-1.5 block w-full" maxlength="150" :value="old('judul', $diubah->judul)" required />
                    <x-input-error :messages="$errors->get('judul')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="isi_pengumuman" value="Isi Pengumuman" />
                    <textarea id="isi_pengumuman" name="isi_pengumuman" rows="8" maxlength="1000" x-model="isi" required
                              class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600"></textarea>
                    <p class="mt-1 text-xs text-slate-400"><span x-text="isi.length">0</span> / 1000 karakter</p>
                    <x-input-error :messages="$errors->get('isi_pengumuman')" class="mt-2" />
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="status_aktif" value="1" @checked(old('status_aktif', $diubah->status_aktif)) class="rounded border-slate-300 text-teal-600 focus:ring-teal-600">
                    Tampilkan ke penghuni (aktif)
                </label>
                <div class="flex gap-3">
                    @if ($ubah)
                        <a href="{{ route('pemilik.pengumuman.index') }}" class="flex-1"><x-secondary-button type="button" class="w-full">Batal</x-secondary-button></a>
                    @endif
                    <x-primary-button class="flex-1 py-3">Simpan Pengumuman</x-primary-button>
                </div>
            </form>
        </x-card>

        <x-card title="Daftar Pengumuman">
            <x-table>
                <x-slot name="head"><th>Judul</th><th>Tanggal Terbit</th><th>Status</th><th class="text-right">Aksi</th></x-slot>
                @forelse ($daftarPengumuman as $p)
                    <tr @class(['bg-teal-50/60' => $diubah->is($p)])>
                        <td class="font-medium text-slate-900">{{ $p->judul }}</td>
                        <td class="whitespace-nowrap">{{ $p->tanggal_publikasi?->translatedFormat('d M Y') }}</td>
                        <td><x-badge :status="$p->status_aktif ? 'aktif' : 'nonaktif'" /></td>
                        <td class="whitespace-nowrap text-right">
                            <a href="{{ route('pemilik.pengumuman.index', ['ubah' => $p->id_pengumuman]) }}" class="rounded border border-teal-600 px-3 py-1 text-xs font-medium text-teal-700 hover:bg-teal-50">Ubah</a>
                            <form method="POST" action="{{ route('pemilik.pengumuman.destroy', $p) }}" class="ms-1 inline" onsubmit="return confirm('Hapus pengumuman ini?')">
                                @csrf @method('DELETE')
                                <button class="rounded border border-red-600 px-3 py-1 text-xs font-medium text-red-600 hover:bg-red-50">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-slate-500">Belum ada pengumuman.</td></tr>
                @endforelse
            </x-table>
        </x-card>
    </div>
</x-app-layout>
