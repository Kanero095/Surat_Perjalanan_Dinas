<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="flex items-center gap-2.5">
                    <h1 class="text-lg font-bold text-slate-900 tracking-tight">Manajemen User</h1>
                    <span class="font-numeric inline-flex items-center rounded-full bg-civic-50 border border-civic-200 px-2.5 py-0.5 text-xs font-semibold text-civic-800">
                        {{ $users->total() }} akun
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">
                    Kelola akun Administrator dan Staf Keuangan yang memiliki akses internal ke aplikasi.
                </p>
            </div>

            <a href="{{ route('users.create') }}"
               class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 bg-civic-600 border border-transparent rounded-md font-semibold text-xs text-white shadow-xs hover:bg-civic-700 focus:outline-none focus:ring-2 focus:ring-civic-500 focus:ring-offset-2 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah User
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-4">
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition
                     class="flex items-center justify-between gap-4 rounded-md bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                    <span>{{ session('success') }}</span>
                    <button type="button" @click="show = false" class="text-emerald-600 hover:text-emerald-900 font-bold text-base leading-none cursor-pointer">
                        &times;
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div x-data="{ show: true }" x-show="show" x-transition
                     class="flex items-center justify-between gap-4 rounded-md bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                    <span>{{ session('error') }}</span>
                    <button type="button" @click="show = false" class="text-rose-600 hover:text-rose-900 font-bold text-base leading-none cursor-pointer">
                        &times;
                    </button>
                </div>
            @endif

            <div class="bg-white border border-slate-200 rounded-lg shadow-xs overflow-hidden">
                <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <form method="GET" action="{{ route('users.index') }}" data-loading-text="Mencari data user..." class="flex items-center gap-2 w-full sm:max-w-md">
                        <div class="relative flex-1">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                            <input
                                type="text"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Cari nama atau email..."
                                class="w-full ps-9 pe-3 py-1.5 rounded-md border-slate-300 bg-white text-sm shadow-xs focus:border-civic-600 focus:ring-civic-600/20 focus:ring-2"
                            />
                        </div>
                        <button type="submit"
                                class="inline-flex items-center px-3.5 py-1.5 bg-civic-900 border border-transparent rounded-md font-semibold text-xs text-white hover:bg-civic-800 transition cursor-pointer">
                            Cari
                        </button>
                        @if ($search !== '')
                            <a href="{{ route('users.index') }}"
                               class="inline-flex items-center px-3 py-1.5 bg-white border border-slate-300 rounded-md font-semibold text-xs text-slate-700 hover:bg-slate-50 transition">
                                Reset
                            </a>
                        @endif
                    </form>

                    <div class="text-xs text-slate-500">
                        Total: <span class="font-numeric font-semibold text-slate-800">{{ $users->total() }}</span> user terdaftar
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th scope="col" class="px-5 py-2.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                                    Nama
                                </th>
                                <th scope="col" class="px-5 py-2.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                                    Email
                                </th>
                                <th scope="col" class="px-5 py-2.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                                    Peran
                                </th>
                                <th scope="col" class="px-5 py-2.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                                    Dibuat
                                </th>
                                <th scope="col" class="px-5 py-2.5 text-right text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-100">
                            @forelse ($users as $user)
                                <tr class="hover:bg-civic-50/35 transition-colors">
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="h-8 w-8 rounded flex items-center justify-center text-xs font-bold border {{ $user->isAdmin() ? 'bg-civic-50 text-civic-800 border-civic-200' : 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <span class="text-sm font-semibold text-slate-900">{{ $user->name }}</span>
                                                @if ($user->is(Auth::user()))
                                                    <span class="inline-flex items-center rounded border border-emerald-200 bg-emerald-50 px-1.5 py-0.5 text-[10px] font-semibold text-emerald-700">
                                                        Akun Anda
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5 whitespace-nowrap text-sm text-slate-600">
                                        {{ $user->email }}
                                    </td>
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        @if ($user->isAdmin())
                                            <span class="inline-flex items-center rounded border border-civic-200 bg-civic-50 px-2 py-0.5 text-[11px] font-semibold text-civic-800">
                                                Admin
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded border border-slate-200 bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-700">
                                                User
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 whitespace-nowrap font-numeric text-xs text-slate-500">
                                        {{ $user->created_at?->format('d/m/Y') }}
                                    </td>
                                    <td class="px-5 py-3.5 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            <a href="{{ route('users.edit', $user) }}"
                                               class="inline-flex items-center px-2.5 py-1.5 bg-white border border-slate-300 rounded text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:border-slate-400 transition">
                                                Edit
                                            </a>

                                            @if ($user->is(Auth::user()))
                                                <span class="inline-flex items-center px-2.5 py-1.5 bg-slate-100 border border-slate-200 rounded text-xs font-medium text-slate-400 cursor-not-allowed"
                                                      title="Akun yang sedang login tidak dapat dihapus">
                                                    Hapus
                                                </span>
                                            @else
                                                <div x-data="{ confirming: false }" class="inline-flex items-center gap-1">
                                                    <button
                                                        type="button"
                                                        x-show="!confirming"
                                                        @click="confirming = true"
                                                        class="inline-flex items-center px-2.5 py-1.5 bg-white border border-slate-200 rounded text-xs font-semibold text-rose-600 hover:bg-rose-50 hover:border-rose-200 transition cursor-pointer"
                                                    >
                                                        Hapus
                                                    </button>

                                                    <form
                                                        x-show="confirming"
                                                        x-cloak
                                                        method="POST"
                                                        action="{{ route('users.destroy', $user) }}"
                                                        data-loading-text="Menghapus akun user..."
                                                        class="inline-flex items-center gap-1"
                                                    >
                                                        @csrf
                                                        @method('DELETE')
                                                        <button
                                                            type="submit"
                                                            class="px-2.5 py-1.5 bg-rose-600 border border-transparent rounded text-xs font-semibold text-white hover:bg-rose-700 transition cursor-pointer"
                                                        >
                                                            Ya, Hapus
                                                        </button>
                                                        <button
                                                            type="button"
                                                            @click="confirming = false"
                                                            class="px-2.5 py-1.5 bg-white border border-slate-300 rounded text-xs font-semibold text-slate-700 hover:bg-slate-50 transition cursor-pointer"
                                                        >
                                                            Batal
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">
                                        Tidak ada data user yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($users->hasPages())
                    <div class="px-4 py-3 border-t border-slate-200 bg-slate-50/70">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
