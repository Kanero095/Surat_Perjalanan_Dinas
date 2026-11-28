<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-900 tracking-tight">Masuk ke Sistem</h2>
        <p class="mt-1 text-sm text-slate-600">Gunakan akun email dan kata sandi resmi Anda untuk melanjutkan.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" data-loading-text="Memverifikasi akun..." data-loading-subtitle="Memeriksa kredensial masuk Anda..." class="flex flex-col gap-4">
        @csrf

        <div>
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input
                id="email"
                class="block mt-1.5 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="nama@spm.local"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" value="Kata Sandi" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-medium text-civic-600 hover:text-civic-800 hover:underline focus:outline-none" href="{{ route('password.request') }}">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>

            <x-text-input
                id="password"
                class="block mt-1.5 w-full"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan kata sandi"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-civic-600 shadow-xs focus:ring-civic-500" name="remember">
                <span class="text-sm text-slate-600">Ingat sesi saya</span>
            </label>
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full py-2.5">
                Masuk
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
