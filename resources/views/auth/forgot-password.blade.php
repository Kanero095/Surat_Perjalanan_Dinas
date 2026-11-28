<x-guest-layout>
    <div class="mb-5">
        <h2 class="text-xl font-bold text-slate-900 tracking-tight">Lupa Kata Sandi</h2>
        <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">
            Masukkan alamat email akun Anda untuk menerima tautan pengaturan ulang kata sandi, atau hubungi Administrator untuk reset manual.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" data-loading-text="Mengirim tautan reset..." class="flex flex-col gap-4">
        @csrf

        <div>
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input id="email" class="block mt-1.5 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-between gap-3 pt-2">
            <a href="{{ route('login') }}" class="text-sm font-medium text-slate-600 hover:text-civic-700">
                &larr; Kembali ke Masuk
            </a>
            <x-primary-button>
                Kirim Tautan Reset
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
