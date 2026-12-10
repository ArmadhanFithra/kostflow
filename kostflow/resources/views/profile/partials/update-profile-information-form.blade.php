@php $nama = $akun->penghuni?->nama_penghuni ?? $akun->username; @endphp

<x-card class="p-6 sm:p-8">
    <div class="flex items-center gap-5">
        <span class="grid h-16 w-16 shrink-0 place-items-center rounded-full bg-teal-50 text-2xl font-bold text-teal-700 ring-4 ring-teal-50/60" aria-hidden="true">
            {{ Str::upper(Str::substr($nama, 0, 1)) }}
        </span>
        <div>
            <h2 class="text-lg font-semibold text-slate-900">{{ $nama }}</h2>
            <span class="mt-1 inline-block rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-semibold uppercase tracking-wide text-teal-700">
                {{ $akun->isPemilik() ? 'Pemilik Kos' : 'Penghuni Kos' }}
            </span>
        </div>
    </div>

    <dl class="mt-6 grid gap-4 sm:grid-cols-2">
        <div>
            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Username</dt>
            <dd class="mt-1.5 rounded-lg border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-600">{{ $akun->username }}</dd>
        </div>
        <div>
            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">{{ $akun->penghuni ? 'Kamar' : 'Peran' }}</dt>
            <dd class="mt-1.5 rounded-lg border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-600">
                {{ $akun->penghuni ? 'Kamar '.($akun->penghuni->kamar?->nomor_kamar ?? '-') : 'Pemilik Kos' }}
            </dd>
        </div>
    </dl>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6">
        @csrf
        @method('patch')

        <x-input-label for="no_whatsapp" value="Nomor WhatsApp" />
        <div class="relative mt-1.5">
            <x-icon name="phone" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-teal-600" />
            <x-text-input id="no_whatsapp" name="no_whatsapp" type="tel" class="block w-full py-2.5 ps-11"
                          :value="old('no_whatsapp', $akun->no_whatsapp)" required autocomplete="tel" placeholder="0812-3456-7890" />
        </div>
        <x-input-error class="mt-2" :messages="$errors->updateProfil->get('no_whatsapp')" />
        <p class="mt-2 text-xs text-slate-500">Nomor ini dipakai untuk saling menghubungi antara pemilik dan penghuni kos.</p>

        <div class="mt-6 flex flex-wrap items-center justify-end gap-4">
            @if (session('status') === 'profil-diperbarui')
                <p role="status" class="text-sm text-green-700">Nomor WhatsApp berhasil disimpan.</p>
            @endif
            <x-secondary-button type="submit">Simpan Nomor</x-secondary-button>
        </div>
    </form>
</x-card>
