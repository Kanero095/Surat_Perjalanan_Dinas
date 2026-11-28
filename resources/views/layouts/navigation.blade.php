<nav x-data="{ open: false }" class="sticky top-0 z-40 bg-civic-900 text-white border-b border-civic-800 shadow-xs">
    <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-14">
            <div class="flex items-center">
                <!-- Brand Identity -->
                <a href="{{ route('dashboard') }}" class="shrink-0 flex items-center gap-2.5 pe-4 border-r border-white/15">
                    <x-application-logo class="h-8 w-8 text-sky-300 shrink-0" />
                    <div class="flex flex-col leading-tight">
                        <span class="font-bold text-sm tracking-tight text-white">Ceklis SPM</span>
                        <span class="text-[10px] font-medium text-blue-200/80 hidden xl:block">Dinas Perkim Prov. Sumsel</span>
                    </div>
                </a>

                <!-- Primary Navigation Links -->
                <div class="hidden md:flex items-center ms-2">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                        </svg>
                        <span>Dashboard</span>
                    </x-nav-link>

                    <x-nav-link :href="route('spm.index')" :active="request()->routeIs('spm.index', 'spm.edit')">
                        <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                        <span>Riwayat SPM</span>
                    </x-nav-link>

                    <x-nav-link :href="route('spm.create')" :active="request()->routeIs('spm.create')">
                        <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span>Buat Surat</span>
                    </x-nav-link>

                    @if (Auth::user()->isAdmin())
                        <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                            <svg class="w-4 h-4 opacity-80" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                            </svg>
                            <span>Manajemen User</span>
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Account Dropdown -->
            <div class="hidden md:flex md:items-center gap-3">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2.5 px-2.5 py-1.5 rounded-md border border-white/15 bg-white/5 hover:bg-white/10 text-sm font-medium text-white focus:outline-none focus:ring-2 focus:ring-sky-300/60 transition cursor-pointer">
                            <span class="h-6 w-6 rounded bg-sky-400/25 border border-sky-300/40 flex items-center justify-center text-xs font-bold text-sky-100">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                            <span class="max-w-[140px] truncate">{{ Auth::user()->name }}</span>
                            <span class="inline-flex items-center rounded px-1.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider {{ Auth::user()->isAdmin() ? 'bg-sky-400/25 text-sky-100 border border-sky-300/30' : 'bg-white/10 text-blue-100 border border-white/15' }}">
                                {{ Auth::user()->isAdmin() ? 'Admin' : 'Staf' }}
                            </span>
                            <svg class="fill-current h-3.5 w-3.5 text-blue-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-3.5 py-2 border-b border-slate-100">
                            <div class="text-xs font-semibold text-slate-900 truncate">{{ Auth::user()->name }}</div>
                            <div class="text-[11px] text-slate-500 truncate">{{ Auth::user()->email }}</div>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            Profil Saya
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}" data-loading-text="Keluar dari sistem...">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    class="text-rose-700 hover:bg-rose-50 hover:text-rose-800"
                                    onclick="event.preventDefault(); this.closest('form').requestSubmit();">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile Hamburger -->
            <div class="-me-2 flex items-center md:hidden">
                <button @click="open = ! open" aria-label="Buka menu navigasi" class="inline-flex items-center justify-center p-2 rounded-md text-blue-100 hover:text-white hover:bg-white/10 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Responsive Navigation Drawer -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden bg-civic-950 border-t border-white/10">
        <div class="pt-2 pb-3 flex flex-col gap-0.5">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('spm.index')" :active="request()->routeIs('spm.index', 'spm.edit')">
                Riwayat SPM
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('spm.create')" :active="request()->routeIs('spm.create')">
                Buat Surat
            </x-responsive-nav-link>

            @if (Auth::user()->isAdmin())
                <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                    Manajemen User
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-3 pb-3 border-t border-white/10">
            <div class="px-4 flex items-center justify-between">
                <div>
                    <div class="font-semibold text-sm text-white">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-blue-200/80">{{ Auth::user()->email }}</div>
                </div>
                <span class="inline-flex items-center rounded px-2 py-0.5 text-[11px] font-semibold uppercase tracking-wider bg-white/10 text-sky-200">
                    {{ Auth::user()->isAdmin() ? 'Admin' : 'Staf' }}
                </span>
            </div>

            <div class="mt-2.5 flex flex-col gap-0.5">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Profil Saya
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}" data-loading-text="Keluar dari sistem...">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').requestSubmit();">
                        Keluar
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
