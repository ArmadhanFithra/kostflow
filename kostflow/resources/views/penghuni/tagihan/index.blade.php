<x-app-layout>
    <x-slot name="title">Tagihan & Riwayat</x-slot>
    <x-slot name="header">Tagihan & Riwayat</x-slot>
    <x-slot name="subtitle">Kelola tagihan sewa dan unggah bukti pembayaran Anda.</x-slot>

    @if ($aktif)
        <div class="grid gap-6 lg:grid-cols-2">
            <x-card class="p-6 sm:p-8">
                <div class="flex items-start justify-between gap-4">
                    <h2 class="text-lg font-semibold">Tagihan Aktif</h2>
                    <x-badge :status="$aktif->status_tagihan" />
                </div>
                <dl class="mt-6 grid grid-cols-2 gap-4">
                    <div><dt class="text-xs uppercase tracking-wide text-slate-500">No. Invoice</dt><dd class="mt-1 font-medium">{{ $aktif->kode_tagihan }}</dd></div>
                    <div><dt class="text-xs uppercase tracking-wide text-slate-500">Periode</dt><dd class="mt-1 font-medium">{{ nama_periode($aktif->periode) }}</dd></div>
                    <div class="col-span-2">
                        <dt class="text-xs uppercase tracking-wide text-slate-500">{{ $aktif->sisa_tagihan < $aktif->total_tagihan ? 'Sisa Tagihan' : 'Total Tagihan' }}</dt>
                        <dd class="mt-1 text-3xl font-bold text-teal-600">{{ rupiah($aktif->sisa_tagihan) }}</dd>
                        <dd class="mt-1 text-xs text-slate-500">
                            Sewa {{ rupiah($aktif->nominal_tagihan) }}@if ($aktif->biaya_utility > 0) + utilitas {{ rupiah($aktif->biaya_utility) }}@endif
                            · Jatuh tempo {{ $aktif->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}
                        </dd>
                    </div>
                </dl>
                <div class="mt-6 rounded-xl border border-teal-200 bg-teal-50/60 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-teal-700">Tujuan Transfer</p>
                    <p class="mt-2 text-sm font-semibold">{{ $rekening['bank'] }}</p>
                    <p class="text-xl font-bold tracking-wide">{{ $rekening['nomor'] }}</p>
                    <p class="text-sm text-slate-600">a.n. {{ $rekening['atas_nama'] }}</p>
                </div>
            </x-card>

            <x-card class="p-6 sm:p-8">
                <h2 class="text-lg font-semibold">Unggah Bukti Pembayaran</h2>
                @php $terakhir = $aktif->pembayaran->first(); @endphp

                @if ($aktif->status_tagihan === 'menunggu_verifikasi')
                    <x-alert type="success" class="mt-6">Bukti transfer sudah dikirim dan sedang diverifikasi pemilik kos.</x-alert>
                @else
                    @if ($terakhir?->status_verifikasi === 'ditolak')
                        <x-alert type="error" class="mt-6">Bukti sebelumnya ditolak: {{ $terakhir->alasan_penolakan }}. Silakan unggah ulang.</x-alert>
                    @endif
                    <form method="POST" action="{{ route('penghuni.tagihan.unggah', $aktif) }}" enctype="multipart/form-data" class="mt-6 space-y-5"
                          x-data="{ nama: '' }">
                        @csrf
                        <label for="file_bukti" class="flex cursor-pointer flex-col items-center rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 px-6 py-8 text-center hover:border-teal-500">
                            <span class="grid h-10 w-10 place-items-center rounded-full bg-white text-teal-600 shadow-sm">
                                <x-icon name="pembayaran" class="h-5 w-5" />
                            </span>
                            <span class="mt-3 text-sm font-semibold" x-text="nama || 'Pilih File Bukti Transfer'">Pilih File Bukti Transfer</span>
                            <span class="mt-1 text-xs text-slate-500">JPG, PNG, PDF maks. 5 MB</span>
                            <input id="file_bukti" name="file_bukti" type="file" accept=".jpg,.jpeg,.png,.pdf" class="sr-only" required
                                   @change="nama = $event.target.files[0]?.name ?? ''">
                        </label>
                        <x-input-error :messages="$errors->get('file_bukti')" />
                        <div>
                            <x-input-label for="catatan_transfer" value="Catatan Keterangan Transfer" />
                            <x-text-input id="catatan_transfer" name="catatan_transfer" class="mt-1.5 block w-full" :value="old('catatan_transfer')"
                                          placeholder="Contoh: Transfer dari rekening BCA a.n. Budi" />
                            <x-input-error :messages="$errors->get('catatan_transfer')" class="mt-2" />
                        </div>
                        <x-primary-button class="w-full py-3">Unggah Bukti</x-primary-button>
                    </form>
                @endif
            </x-card>
        </div>
    @else
        <x-alert type="success">Tidak ada tagihan aktif. Semua tagihan Anda sudah lunas.</x-alert>
    @endif

    <x-card title="Riwayat Pembayaran" class="mt-6">
        <x-slot name="actions">
            <form method="GET" class="flex flex-wrap items-center gap-2 text-sm">
                <x-text-input type="month" name="periode" :value="request('periode')" aria-label="Periode" />
                <x-select name="status" aria-label="Status">
                    <option value="">Semua status</option>
                    @foreach (['belum_bayar', 'menunggu_verifikasi', 'cicilan', 'ditolak', 'tertunggak', 'lunas'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s === 'belum_bayar' ? 'Belum Lunas' : Str::headline($s) }}</option>
                    @endforeach
                </x-select>
                <x-secondary-button type="submit">Filter</x-secondary-button>
            </form>
        </x-slot>
        <x-table>
            <x-slot name="head"><th>No. Invoice</th><th>Periode</th><th>Nominal</th><th>Status</th><th class="text-right">Aksi</th></x-slot>
            @forelse ($riwayat as $t)
                <tr>
                    <td class="font-medium text-slate-900">{{ $t->kode_tagihan }}</td>
                    <td>{{ nama_periode($t->periode) }}</td>
                    <td class="font-semibold">{{ rupiah($t->total_tagihan) }}</td>
                    <td><x-badge :status="$t->status_tagihan" /></td>
                    <td class="text-right">
                        @if ($t->status_tagihan === 'lunas')
                            <a href="{{ route('penghuni.tagihan.kwitansi', $t) }}"><x-secondary-button type="button" class="!px-3 !py-1.5 text-xs">Unduh Kwitansi (PDF)</x-secondary-button></a>
                        @else
                            <span class="text-xs text-slate-500">Sisa {{ rupiah($t->sisa_tagihan) }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-slate-500">Tidak ada tagihan yang cocok.</td></tr>
            @endforelse
        </x-table>
    </x-card>
</x-app-layout>
