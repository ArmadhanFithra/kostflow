@php $ubah = $penghuni->exists; @endphp
<x-app-layout>
    <x-slot name="title">{{ $ubah ? 'Ubah' : 'Tambah' }} Penghuni</x-slot>
    <x-slot name="header">{{ $ubah ? 'Ubah Data '.$penghuni->nama_penghuni : 'Tambah Penghuni' }}</x-slot>
    <x-slot name="subtitle">{{ $ubah ? 'Pindah kamar dilakukan lewat menu Pindah Kamar.' : 'Akun login penghuni dibuat sekaligus.' }}</x-slot>

    <form method="POST" action="{{ $ubah ? route('pemilik.penghuni.update', $penghuni) : route('pemilik.penghuni.store') }}" class="grid max-w-3xl gap-6">
        @csrf
        @if ($ubah) @method('PUT') @endif

        <x-card title="Data Penghuni" class="[&>div]:p-6">
            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <x-input-label for="nama_penghuni" value="Nama Lengkap" />
                    <x-text-input id="nama_penghuni" name="nama_penghuni" class="mt-1.5 block w-full" :value="old('nama_penghuni', $penghuni->nama_penghuni)" required autofocus />
                    <x-input-error :messages="$errors->get('nama_penghuni')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="no_whatsapp" value="Nomor WhatsApp" />
                    <x-text-input id="no_whatsapp" name="no_whatsapp" type="tel" class="mt-1.5 block w-full" :value="old('no_whatsapp', $penghuni->no_whatsapp)" required placeholder="0812-3456-7890" />
                    <x-input-error :messages="$errors->get('no_whatsapp')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="tanggal_masuk" value="Tanggal Masuk" />
                    <x-text-input id="tanggal_masuk" name="tanggal_masuk" type="date" class="mt-1.5 block w-full" :value="old('tanggal_masuk', $penghuni->tanggal_masuk?->format('Y-m-d'))" />
                    <x-input-error :messages="$errors->get('tanggal_masuk')" class="mt-2" />
                </div>
                <div class="sm:col-span-2">
                    <x-input-label for="id_kamar" value="Kamar" />
                    @if ($ubah)
                        <p class="mt-1.5 text-sm text-slate-700">Kamar {{ $penghuni->kamar?->nomor_kamar ?? '-' }}</p>
                    @else
                        <x-select id="id_kamar" name="id_kamar" class="mt-1.5 block w-full" required>
                            <option value="">— Pilih kamar —</option>
                            @foreach ($daftarKamar as $k)
                                <option value="{{ $k->id_kamar }}" @selected(old('id_kamar') == $k->id_kamar)>
                                    Kamar {{ $k->nomor_kamar }} · {{ $k->tipe_kamar }} · {{ rupiah($k->tarif_kamar) }} ({{ $k->penghuni_aktif_count }}/{{ $k->kapasitas }})
                                </option>
                            @endforeach
                        </x-select>
                        @if ($daftarKamar->isEmpty())
                            <p class="mt-2 text-xs text-amber-700">Tidak ada kamar tersedia. Tambah kamar atau aktifkan kamar dulu.</p>
                        @endif
                    @endif
                    <x-input-error :messages="$errors->get('id_kamar')" class="mt-2" />
                </div>
            </div>
        </x-card>

        <x-card title="Akun Login" class="[&>div]:p-6">
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <x-input-label for="username" value="Username" />
                    @if ($ubah)
                        <p class="mt-1.5 text-sm text-slate-700">{{ $penghuni->akun?->username ?? '-' }}</p>
                    @else
                        <x-text-input id="username" name="username" class="mt-1.5 block w-full" :value="old('username')" required placeholder="budi_01" />
                    @endif
                    <x-input-error :messages="$errors->get('username')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="password" :value="$ubah ? 'Reset Password (opsional)' : 'Password Awal'" />
                    <x-text-input id="password" name="password" type="text" class="mt-1.5 block w-full" autocomplete="new-password" :required="! $ubah" />
                    <p class="mt-1.5 text-xs text-slate-500">Min. 6 karakter, huruf dan angka. Berikan ke penghuni, lalu minta ia menggantinya.</p>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>
            </div>
        </x-card>

        <div class="flex justify-end gap-3">
            <a href="{{ route('pemilik.penghuni.index') }}"><x-secondary-button type="button">Batal</x-secondary-button></a>
            <x-primary-button>Simpan</x-primary-button>
        </div>
    </form>
</x-app-layout>
