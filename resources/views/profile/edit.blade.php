<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-lg font-bold text-slate-900 tracking-tight">Pengaturan Profil</h1>
                <p class="text-xs text-slate-500 mt-0.5">Kelola informasi akun dan keamanan kata sandi Anda.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
                <div class="p-6 bg-white border border-slate-200 rounded-lg shadow-xs">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div class="p-6 bg-white border border-slate-200 rounded-lg shadow-xs">
                    @include('profile.partials.update-password-form')
                </div>

                <div class="lg:col-span-2 p-6 bg-white border border-rose-200 rounded-lg shadow-xs">
                    <div class="max-w-2xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
