<x-guest-layout>
    <div x-data="{ role: @js(old('role', 'penghuni')), lihat: false }">
        <h1 class="text-2xl font-bold text-slate-900">Masuk ke KostFlow</h1>
        <p class="mt-1 text-sm text-slate-500">Gunakan akun yang diberikan oleh pemilik kos.</p>

        {{-- UC-01 AF-01: pengguna memilih masuk sebagai Penghuni atau Pemilik --}}
        <div class="mt-6 grid grid-cols-2 border-b border-slate-200" role="tablist" aria-label="Masuk sebagai">
            @foreach (['penghuni' => 'Penghuni Kos', 'pemilik' => 'Pemilik Kos'] as $nilai => $label)
                <button type="button" role="tab" @click="role = '{{ $nilai }}'" :aria-selected="role === '{{ $nilai }}'"
                        :class="role === '{{ $nilai }}' ? 'border-teal-600 text-teal-700 font-semibold' : 'border-transparent text-slate-500 hover:text-slate-700'"
                        class="-mb-px border-b-2 pb-3 text-sm font-medium transition">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        @if ($errors->has('username'))
            <x-alert type="error" class="mt-6">{{ $errors->first('username') }}</x-alert>
        @endif

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5" novalidate>
            @csrf
            <input type="hidden" name="role" :value="role" value="{{ old('role', 'penghuni') }}">

            <div>
                <x-input-label for="username" value="Username" />
                <div class="relative mt-1.5">
                    <x-icon name="user" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                    <x-text-input id="username" class="block w-full py-3 ps-11" type="text" name="username" :value="old('username')"
                                  required autofocus autocomplete="username" />
                </div>
            </div>

            <div>
                <x-input-label for="password" value="Password" />
                <div class="relative mt-1.5">
                    <x-icon name="lock" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                    <x-text-input id="password" class="block w-full py-3 pe-11 ps-11" x-bind:type="lihat ? 'text' : 'password'" type="password"
                                  name="password" required autocomplete="current-password" />
                    <button type="button" @click="lihat = !lihat" :aria-label="lihat ? 'Sembunyikan password' : 'Tampilkan password'"
                            class="absolute right-3 top-1/2 -translate-y-1/2 rounded p-0.5 text-slate-400 hover:text-slate-600">
                        <x-icon name="eye-off" class="h-5 w-5" x-show="!lihat" />
                        <x-icon name="eye" class="h-5 w-5" x-show="lihat" style="display: none;" />
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <label for="remember_me" class="inline-flex items-center gap-2">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-teal-600 focus:ring-teal-600">
                <span class="text-sm text-slate-600">Ingat saya</span>
            </label>

            <x-primary-button class="w-full py-3 text-base">Login</x-primary-button>
        </form>
    </div>
</x-guest-layout>
