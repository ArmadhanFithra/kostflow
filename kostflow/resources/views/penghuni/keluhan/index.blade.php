<x-app-layout>
    <x-slot name="title">Keluhan</x-slot>
    <x-slot name="header">Kirim & Pantau Keluhan Fasilitas</x-slot>
    <x-slot name="subtitle">Laporkan kerusakan fasilitas kos dan pantau tanggapan pengelola.</x-slot>

    <div class="grid gap-6 lg:grid-cols-2 lg:items-start">
        <x-card class="p-6 sm:p-8">
            <h2 class="text-lg font-semibold">Form Keluhan Fasilitas</h2>
            <form method="POST" action="{{ route('penghuni.keluhan.store') }}" enctype="multipart/form-data" class="mt-6 space-y-5" x-data="{ nama: '' }">
                @csrf
                <div>
                    <x-input-label for="deskripsi" value="Deskripsi Kendala Fasilitas" />
                    <textarea id="deskripsi" name="deskripsi" rows="5" maxlength="2000" required
                              placeholder="Ceritakan kendala yang Anda alami, termasuk lokasi dan sejak kapan terjadi"
                              class="mt-1.5 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-teal-600 focus:ring-teal-600">{{ old('deskripsi') }}</textarea>
                    <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
                </div>
                <div>
                    <div class="flex items-center justify-between">
                        <x-input-label for="file_foto" value="Lampirkan Foto Bukti Kerusakan" />
                        <span class="rounded bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase text-slate-500">Opsional</span>
                    </div>
                    <label for="file_foto" class="mt-1.5 flex cursor-pointer flex-col items-center rounded-xl border-2 border-dashed border-teal-200 bg-teal-50/40 px-6 py-7 text-center hover:border-teal-500">
                        <x-icon name="keluhan" class="h-6 w-6 text-teal-600" />
                        <span class="mt-2 text-sm font-medium" x-text="nama || 'Pilih foto'">Pilih foto</span>
                        <span class="mt-1 text-xs text-slate-500">Format JPG atau PNG, maksimal 5 MB</span>
                        <input id="file_foto" name="file_foto" type="file" accept=".jpg,.jpeg,.png" class="sr-only" @change="nama = $event.target.files[0]?.name ?? ''">
                    </label>
                    <x-input-error :messages="$errors->get('file_foto')" class="mt-2" />
                </div>
                <x-primary-button class="w-full py-3">Kirim Keluhan</x-primary-button>
            </form>
        </x-card>

        <x-card class="p-6 sm:p-8">
            <h2 class="text-lg font-semibold">Daftar Status Aduan Saya</h2>
            <div class="mt-6 space-y-4">
                @forelse ($daftarKeluhan as $k)
                    <article class="rounded-xl border border-slate-200 p-5">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="font-semibold text-slate-900">{{ Str::limit($k->deskripsi, 80) }}</p>
                                <p class="text-sm text-slate-500">Diajukan: {{ $k->tanggal_dibuat?->translatedFormat('d F Y') }}</p>
                            </div>
                            <x-badge :status="$k->status_keluhan" />
                        </div>
                        @if ($k->file_foto)
                            <a href="{{ route('foto-keluhan', $k) }}" target="_blank" class="mt-2 inline-block text-xs text-teal-700 hover:underline">Lihat foto</a>
                        @endif
                        @if ($k->catatan_respon)
                            <div class="mt-4 rounded-lg border border-slate-200 bg-slate-50 p-4 text-sm">
                                <p class="text-xs font-bold uppercase text-slate-700">Tanggapan Pemilik</p>
                                <p class="mt-1 whitespace-pre-line text-slate-600">{{ $k->catatan_respon }}</p>
                            </div>
                        @endif
                    </article>
                @empty
                    <p class="rounded-xl border border-dashed border-slate-200 p-8 text-center text-sm text-slate-400">Belum ada aduan. Aduan Anda akan muncul di sini.</p>
                @endforelse
            </div>
        </x-card>
    </div>
</x-app-layout>
