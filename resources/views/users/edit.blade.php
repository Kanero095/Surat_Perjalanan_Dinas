<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-lg font-bold text-slate-900 tracking-tight">Edit User</h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Perbarui informasi akun atau reset kata sandi untuk <strong class="text-slate-700">{{ $user->name }}</strong>.
                </p>
            </div>

            <a href="{{ route('users.index') }}"
               class="inline-flex items-center px-3.5 py-2 bg-white border border-slate-300 rounded-md font-semibold text-xs text-slate-700 shadow-xs hover:bg-slate-50 transition">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-slate-200 rounded-lg shadow-xs p-6">
                <form method="POST" action="{{ route('users.update', $user) }}" data-loading-text="Menyimpan perubahan user..." class="flex flex-col gap-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="name" value="Nama Lengkap" />
                        <x-text-input
                            id="name"
                            name="name"
                            type="text"
                            class="mt-1.5 block w-full"
                            :value="old('name', $user->name)"
                            required
                            autofocus
                            autocomplete="name"
                        />
                        <x-input-error class="mt-1.5" :messages="$errors->get('name')" />
                    </div>

                    <div>
                        <x-input-label for="email" value="Alamat Email" />
                        <x-text-input
                            id="email"
                            name="email"
                            type="email"
                            class="mt-1.5 block w-full"
                            :value="old('email', $user->email)"
                            required
                            autocomplete="username"
                        />
                        <x-input-error class="mt-1.5" :messages="$errors->get('email')" />
                    </div>

                    <div>
                        <x-input-label for="role" value="Peran (Role)" />
                        <select
                            id="role"
                            name="role"
                            required
                            class="mt-1.5 block w-full rounded-md border-slate-300 bg-white text-sm text-slate-900 shadow-xs focus:border-civic-600 focus:ring-civic-600/20 focus:ring-2"
                        >
                            <option value="user" @selected(old('role', $user->role) === 'user')>User (Staf Keuangan)</option>
                            <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin (Administrator)</option>
                        </select>
                        <x-input-error class="mt-1.5" :messages="$errors->get('role')" />
                    </div>

                    <div class="border-t border-slate-200 pt-4 flex flex-col gap-4">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Reset Kata Sandi (Opsional)</h3>
                            <p class="mt-0.5 text-xs text-slate-500">
                                Kosongkan kolom di bawah jika tidak ingin mengubah kata sandi user ini.
                            </p>
                        </div>

                        <div>
                            <x-input-label for="password" value="Kata Sandi Baru" />
                            <x-text-input
                                id="password"
                                name="password"
                                type="password"
                                class="mt-1.5 block w-full"
                                autocomplete="new-password"
                            />
                            <x-input-error class="mt-1.5" :messages="$errors->get('password')" />
                        </div>

                        <div>
                            <x-input-label for="password_confirmation" value="Konfirmasi Kata Sandi Baru" />
                            <x-text-input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                class="mt-1.5 block w-full"
                                autocomplete="new-password"
                            />
                            <x-input-error class="mt-1.5" :messages="$errors->get('password_confirmation')" />
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-slate-200">
                        <a href="{{ route('users.index') }}"
                           class="inline-flex items-center px-4 py-2 bg-white border border-slate-300 rounded-md font-semibold text-sm text-slate-700 hover:bg-slate-50 transition">
                            Batal
                        </a>
                        <x-primary-button>
                            Simpan Perubahan
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
