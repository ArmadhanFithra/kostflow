<x-card class="p-6 sm:p-8" x-data="{ lihat: false }">
    <div class="flex items-center justify-between gap-4">
        <h2 class="text-lg font-semibold text-slate-900">Ubah Password</h2>
        <button type="button" @click="lihat = !lihat" class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 hover:text-slate-700">
            <x-icon name="eye" class="h-4 w-4" x-show="!lihat" />
            <x-icon name="eye-off" class="h-4 w-4" x-show="lihat" style="display: none;" />
            <span x-text="lihat ? 'Sembunyikan' : 'Tampilkan'">Tampilkan</span>
        </button>
    </div>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('put')

        @foreach ([
            ['password_lama', 'Password Lama', 'current-password'],
            ['password', 'Password Baru (min. 6 karakter)', 'new-password'],
            ['password_confirmation', 'Ulangi Password Baru', 'new-password'],
        ] as [$field, $label, $autocomplete])
            <div>
                <x-input-label :for="$field" :value="$label" />
                <div class="relative mt-1.5">
                    <x-icon name="lock" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                    <x-text-input :id="$field" :name="$field" type="password" x-bind:type="lihat ? 'text' : 'password'"
                                  class="block w-full py-2.5 ps-11" :autocomplete="$autocomplete" />
                </div>
                <x-input-error :messages="$errors->updatePassword->get($field)" class="mt-2" />
            </div>
        @endforeach

        <p class="text-xs text-slate-500">Gunakan kombinasi huruf dan angka.</p>

        <div class="flex flex-wrap items-center justify-end gap-4 border-t border-slate-100 pt-5">
            @if (session('status') === 'password-diperbarui')
                <p role="status" class="text-sm text-green-700">Password berhasil diubah.</p>
            @endif
            <x-primary-button>Perbarui Password</x-primary-button>
        </div>
    </form>
</x-card>
