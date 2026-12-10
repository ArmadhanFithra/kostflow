<x-app-layout>
    <x-slot name="title">Keluhan</x-slot>
    <x-slot name="header">Kelola Keluhan Fasilitas</x-slot>
    <x-slot name="subtitle">Pantau dan tanggapi setiap keluhan fasilitas dari penghuni kos.</x-slot>

    <div class="grid gap-6 xl:grid-cols-[1fr_22rem] xl:items-start">
        <x-card title="Daftar Keluhan">
            <nav class="flex flex-wrap gap-2 border-b border-slate-100 px-6 py-4 text-sm font-medium" aria-label="Filter status">
                @foreach (['' => 'Semua', 'menunggu' => 'Menunggu', 'sedang_diproses' => 'Sedang Diproses', 'selesai' => 'Selesai'] as $nilai => $label)
                    <a href="{{ route('pemilik.keluhan.index', array_filter(['status' => $nilai])) }}"
                       @class(['rounded-full px-4 py-1.5', 'bg-teal-600 text-white' => $status == $nilai, 'bg-slate-100 text-slate-600 hover:bg-slate-200' => $status != $nilai])>{{ $label }}</a>
                @endforeach
            </nav>
            <x-table>
                <x-slot name="head"><th>Tanggal</th><th>Kamar</th><th>Penghuni</th><th>Keluhan</th><th>Status</th><th class="text-right">Aksi</th></x-slot>
                @forelse ($daftarKeluhan as $k)
                    <tr @class(['bg-teal-50/60' => $dipilih?->is($k)])>
                        <td class="whitespace-nowrap">{{ $k->tanggal_dibuat?->translatedFormat('d M Y') }}</td>
                        <td class="font-semibold text-slate-900">{{ $k->kamar?->nomor_kamar }}</td>
                        <td>{{ $k->penghuni?->nama_penghuni }}</td>
                        <td class="max-w-xs">{{ Str::limit($k->deskripsi, 70) }}</td>
                        <td><x-badge :status="$k->status_keluhan" /></td>
                        <td class="text-right">
                            <a href="{{ route('pemilik.keluhan.index', array_filter(['status' => $status, 'pilih' => $k->id_keluhan])) }}" class="font-medium text-teal-700 hover:underline">
                                {{ $k->status_keluhan === 'selesai' ? 'Detail' : 'Tanggapi' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-slate-500">Belum ada keluhan.</td></tr>
                @endforelse
            </x-table>
        </x-card>

        @if ($dipilih)
            <x-card title="Detail Keluhan">
                <form method="POST" action="{{ route('pemilik.keluhan.update', $dipilih) }}" class="space-y-5 p-6">
                    @csrf @method('PUT')
                    @if ($dipilih->file_foto)
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Foto Keluhan</p>
                            <a href="{{ route('foto-keluhan', $dipilih) }}" target="_blank">
                                <img src="{{ route('foto-keluhan', $dipilih) }}" alt="Foto keluhan kamar {{ $dipilih->kamar?->nomor_kamar }}" class="mt-2 max-h-52 w-full rounded-xl object-cover">
                            </a>
                        </div>
                    @endif
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pengirim</p>
                        <p class="mt-1 font-medium">Kamar {{ $dipilih->kamar?->nomor_kamar }} — {{ $dipilih->penghuni?->nama_penghuni }}</p>
                        @if ($dipilih->penghuni?->no_whatsapp)
                            <a href="https://wa.me/{{ preg_replace(['/\D/', '/^0/'], ['', '62'], $dipilih->penghuni->no_whatsapp) }}" target="_blank" rel="noopener" class="text-xs text-teal-700 hover:underline">Hubungi via WhatsApp</a>
                        @endif
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Isi Keluhan</p>
                        <p class="mt-1.5 whitespace-pre-line rounded-lg bg-slate-50 p-3 text-sm text-slate-700">{{ $dipilih->deskripsi }}</p>
                    </div>
                    <div>
                        <x-input-label for="status_keluhan" value="Status" />
                        <x-select id="status_keluhan" name="status_keluhan" class="mt-1.5 block w-full">
                            @foreach (['menunggu' => 'Menunggu', 'sedang_diproses' => 'Sedang Diproses', 'selesai' => 'Selesai'] as $nilai => $label)
                                <option value="{{ $nilai }}" @selected(old('status_keluhan', $dipilih->status_keluhan) === $nilai)>{{ $label }}</option>
                            @endforeach
                        </x-select>
                        <x-input-error :messages="$errors->get('status_keluhan')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="catatan_respon" value="Catatan Respon Pemilik" />
                        <textarea id="catatan_respon" name="catatan_respon" rows="3" maxlength="1000" placeholder="Contoh: Tukang dijadwalkan datang besok pukul 09.00"
                                  class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600">{{ old('catatan_respon', $dipilih->catatan_respon) }}</textarea>
                        <x-input-error :messages="$errors->get('catatan_respon')" class="mt-2" />
                    </div>
                    <x-primary-button class="w-full py-3">Simpan Status</x-primary-button>
                </form>
            </x-card>
        @endif
    </div>
</x-app-layout>
