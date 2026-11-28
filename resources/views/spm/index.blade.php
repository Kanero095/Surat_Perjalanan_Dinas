@php
    use App\Support\SpmFormConfig;

    $badgeClasses = [
        'surat_1' => 'bg-civic-50 text-civic-800 border-civic-200',
        'surat_2' => 'bg-amber-50 text-amber-800 border-amber-200',
        'keduanya' => 'bg-teal-50 text-teal-800 border-teal-200',
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="flex items-center gap-2.5">
                    <h1 class="text-lg font-bold text-slate-900 tracking-tight">Riwayat SPM</h1>
                    <span class="font-numeric inline-flex items-center rounded-full bg-civic-50 border border-civic-200 px-2.5 py-0.5 text-xs font-semibold text-civic-800">
                        {{ $documents->total() }} berkas
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">
                    Daftar dokumen ceklis penerbitan SPM tersimpan — cari, filter, ubah, atau cetak ulang ke PDF/Word.
                </p>
            </div>

            <a href="{{ route('spm.create') }}"
               class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 bg-civic-600 border border-transparent rounded-md font-semibold text-xs text-white shadow-xs hover:bg-civic-700 focus:outline-none focus:ring-2 focus:ring-civic-500 focus:ring-offset-2 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Buat Surat Baru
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

            <div class="bg-white border border-slate-200 rounded-lg shadow-xs">
                <!-- Operational Filter Tabs & Search Bar -->
                <div class="px-4 py-3.5 border-b border-slate-200 bg-slate-50/60 rounded-t-lg flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                    <!-- Quick Mode Tabs -->
                    <div class="inline-flex items-center rounded-md border border-slate-200 bg-white p-0.5 self-start flex-wrap">
                        <a href="{{ route('spm.index', array_filter(['search' => $search])) }}"
                           class="px-3 py-1.5 rounded text-xs font-semibold transition {{ $jenisSurat === '' ? 'bg-civic-600 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                            Semua
                        </a>
                        @foreach (SpmFormConfig::JENIS_SURAT_SHORT_LABELS as $key => $shortLabel)
                            <a href="{{ route('spm.index', array_filter(['search' => $search, 'jenis_surat' => $key])) }}"
                               class="px-3 py-1.5 rounded text-xs font-semibold transition {{ $jenisSurat === $key ? 'bg-civic-600 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                                {{ $shortLabel }}
                            </a>
                        @endforeach
                    </div>

                    <!-- Search & Select Filter Form -->
                    <form method="GET" action="{{ route('spm.index') }}" data-loading-text="Memuat hasil pencarian..." class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full lg:max-w-xl">
                        <div class="relative flex-1">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                            <input
                                type="text"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Cari nama kegiatan atau pekerjaan..."
                                class="w-full ps-9 pe-3 py-1.5 rounded-md border-slate-300 bg-white text-sm shadow-xs focus:border-civic-600 focus:ring-civic-600/20 focus:ring-2"
                            />
                        </div>

                        <select
                            name="jenis_surat"
                            aria-label="Filter jenis surat"
                            class="py-1.5 rounded-md border-slate-300 bg-white text-sm text-slate-700 shadow-xs focus:border-civic-600 focus:ring-civic-600/20 focus:ring-2"
                        >
                            <option value="">Semua Jenis</option>
                            @foreach (SpmFormConfig::JENIS_SURAT_OPTIONS as $key => $label)
                                <option value="{{ $key }}" @selected($jenisSurat === $key)>{{ $label }}</option>
                            @endforeach
                        </select>

                        <button type="submit"
                                class="inline-flex items-center justify-center px-3.5 py-1.5 bg-civic-900 border border-transparent rounded-md font-semibold text-xs text-white hover:bg-civic-800 transition cursor-pointer">
                            Cari
                        </button>

                        @if ($search !== '' || $jenisSurat !== '')
                            <a href="{{ route('spm.index') }}"
                               class="inline-flex items-center justify-center px-3 py-1.5 bg-white border border-slate-300 rounded-md font-semibold text-xs text-slate-700 hover:bg-slate-50 transition">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                <!-- High-Density Data Grid -->
                <div class="overflow-x-auto xl:overflow-visible">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider w-28">
                                    Tanggal
                                </th>
                                <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider w-28">
                                    Jenis
                                </th>
                                <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                                    Nama Kegiatan &amp; Ringkasan Dana
                                </th>
                                <th scope="col" class="px-4 py-2.5 text-center text-[11px] font-semibold text-slate-500 uppercase tracking-wider w-20">
                                    Kertas
                                </th>
                                <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider w-36">
                                    Pembuat
                                </th>
                                <th scope="col" class="px-4 py-2.5 text-right text-[11px] font-semibold text-slate-500 uppercase tracking-wider w-64">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-100">
                            @forelse ($documents as $document)
                                @php
                                    $primaryKeuangan = $document->jenis_surat === 'surat_2'
                                        ? ($document->data_surat_2['keuangan'] ?? null)
                                        : ($document->data_surat_1['keuangan'] ?? $document->data_surat_2['keuangan'] ?? null);
                                @endphp
                                <tr class="hover:bg-civic-50/35 transition-colors">
                                    <td class="px-4 py-3 whitespace-nowrap font-numeric text-xs text-slate-600">
                                        <div class="font-medium text-slate-800">{{ $document->created_at?->format('d/m/Y') }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $document->created_at?->format('H:i') }}</div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="inline-flex items-center rounded border px-2 py-0.5 text-[11px] font-semibold {{ $badgeClasses[$document->jenis_surat] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                            {{ SpmFormConfig::JENIS_SURAT_SHORT_LABELS[$document->jenis_surat] ?? $document->jenis_surat }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 max-w-md">
                                        <div class="text-sm font-semibold text-slate-900 line-clamp-2">{{ $document->judul_ringkas }}</div>
                                        @if (is_array($primaryKeuangan))
                                            <div class="mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-0.5 text-[11px] text-slate-500">
                                                <span>Pagu: <strong class="font-numeric font-medium text-slate-700">{{ SpmFormConfig::formatRupiah($primaryKeuangan['pagu'] ?? 0) }}</strong></span>
                                                <span>Sisa: <strong class="font-numeric font-medium {{ ($primaryKeuangan['sisa'] ?? 0) < 0 ? 'text-rose-700' : 'text-emerald-700' }}">{{ SpmFormConfig::formatRupiah($primaryKeuangan['sisa'] ?? 0) }}</strong></span>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-center">
                                        <span class="font-numeric inline-flex items-center rounded border border-slate-200 bg-slate-50 px-2 py-0.5 text-[11px] font-semibold text-slate-700">
                                            {{ $document->ukuran_kertas }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-xs text-slate-600">
                                        {{ $document->user?->name ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-right">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            <a href="{{ route('spm.edit', $document) }}"
                                               class="inline-flex items-center px-2.5 py-1.5 bg-white border border-slate-300 rounded text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:border-slate-400 transition">
                                                Edit
                                            </a>

                                            <!-- PDF Dropdown (Teleported so never clipped by table overflow) -->
                                            <div
                                                x-data="{
                                                    open: false,
                                                    top: 0,
                                                    left: 0,
                                                    position() {
                                                        const rect = this.$refs.trigger.getBoundingClientRect();
                                                        const menuWidth = 152;
                                                        const menuHeight = 82;
                                                        const openUp = (window.innerHeight - rect.bottom) < (menuHeight + 16);
                                                        this.top = openUp ? Math.max(8, rect.top - menuHeight - 6) : (rect.bottom + 6);
                                                        this.left = Math.max(8, Math.min(rect.right - menuWidth, window.innerWidth - menuWidth - 8));
                                                    },
                                                    toggle() {
                                                        const willOpen = !this.open;
                                                        window.dispatchEvent(new CustomEvent('close-export-menus'));
                                                        if (willOpen) {
                                                            this.position();
                                                            this.open = true;
                                                        }
                                                    }
                                                }"
                                                @close-export-menus.window="open = false"
                                                @keydown.escape.window="open = false"
                                                @scroll.window="open = false"
                                                @resize.window="open = false"
                                                class="relative inline-block text-left"
                                            >
                                                <button
                                                    x-ref="trigger"
                                                    type="button"
                                                    @click.stop="toggle()"
                                                    :aria-expanded="open"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-50 border border-rose-200 rounded text-xs font-semibold text-rose-700 hover:bg-rose-100 focus:outline-none focus:ring-2 focus:ring-rose-500/40 transition cursor-pointer"
                                                >
                                                    <span>PDF</span>
                                                    <svg class="w-3 h-3 transition-transform duration-150" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                                    </svg>
                                                </button>

                                                <template x-teleport="body">
                                                    <div
                                                        x-show="open"
                                                        x-cloak
                                                        @click.outside="open = false"
                                                        x-transition:enter="transition ease-out duration-100"
                                                        x-transition:enter-start="opacity-0 scale-95"
                                                        x-transition:enter-end="opacity-100 scale-100"
                                                        x-transition:leave="transition ease-in duration-75"
                                                        x-transition:leave-start="opacity-100 scale-100"
                                                        x-transition:leave-end="opacity-0 scale-95"
                                                        :style="`top: ${top}px; left: ${left}px;`"
                                                        class="fixed z-50 w-[152px] rounded-md bg-white border border-slate-200 shadow-lg ring-1 ring-black/5 py-1"
                                                    >
                                                        <a
                                                            href="{{ route('spm.pdf', ['spmDocument' => $document, 'paper' => 'A4']) }}"
                                                            data-export-download
                                                            data-export-label="Membuat dokumen PDF (A4)..."
                                                            data-export-filename="Ceklis-SPM-{{ $document->id }}-A4.pdf"
                                                            @click="open = false"
                                                            class="flex items-center justify-between px-3 py-2 text-xs text-slate-700 hover:bg-rose-50 hover:text-rose-800 transition"
                                                        >
                                                            <span class="font-semibold">PDF (A4)</span>
                                                            @if ($document->ukuran_kertas === 'A4')
                                                                <span class="text-[10px] text-rose-600 font-semibold">Default</span>
                                                            @endif
                                                        </a>
                                                        <a
                                                            href="{{ route('spm.pdf', ['spmDocument' => $document, 'paper' => 'F4']) }}"
                                                            data-export-download
                                                            data-export-label="Membuat dokumen PDF (F4)..."
                                                            data-export-filename="Ceklis-SPM-{{ $document->id }}-F4.pdf"
                                                            @click="open = false"
                                                            class="flex items-center justify-between px-3 py-2 text-xs text-slate-700 hover:bg-rose-50 hover:text-rose-800 transition"
                                                        >
                                                            <span class="font-semibold">PDF (F4)</span>
                                                            @if ($document->ukuran_kertas === 'F4')
                                                                <span class="text-[10px] text-rose-600 font-semibold">Default</span>
                                                            @endif
                                                        </a>
                                                    </div>
                                                </template>
                                            </div>

                                            <!-- Word Dropdown (Teleported so never clipped by table overflow) -->
                                            <div
                                                x-data="{
                                                    open: false,
                                                    top: 0,
                                                    left: 0,
                                                    position() {
                                                        const rect = this.$refs.trigger.getBoundingClientRect();
                                                        const menuWidth = 152;
                                                        const menuHeight = 82;
                                                        const openUp = (window.innerHeight - rect.bottom) < (menuHeight + 16);
                                                        this.top = openUp ? Math.max(8, rect.top - menuHeight - 6) : (rect.bottom + 6);
                                                        this.left = Math.max(8, Math.min(rect.right - menuWidth, window.innerWidth - menuWidth - 8));
                                                    },
                                                    toggle() {
                                                        const willOpen = !this.open;
                                                        window.dispatchEvent(new CustomEvent('close-export-menus'));
                                                        if (willOpen) {
                                                            this.position();
                                                            this.open = true;
                                                        }
                                                    }
                                                }"
                                                @close-export-menus.window="open = false"
                                                @keydown.escape.window="open = false"
                                                @scroll.window="open = false"
                                                @resize.window="open = false"
                                                class="relative inline-block text-left"
                                            >
                                                <button
                                                    x-ref="trigger"
                                                    type="button"
                                                    @click.stop="toggle()"
                                                    :aria-expanded="open"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-civic-50 border border-civic-200 rounded text-xs font-semibold text-civic-700 hover:bg-civic-100 focus:outline-none focus:ring-2 focus:ring-civic-500/40 transition cursor-pointer"
                                                >
                                                    <span>Word</span>
                                                    <svg class="w-3 h-3 transition-transform duration-150" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                                    </svg>
                                                </button>

                                                <template x-teleport="body">
                                                    <div
                                                        x-show="open"
                                                        x-cloak
                                                        @click.outside="open = false"
                                                        x-transition:enter="transition ease-out duration-100"
                                                        x-transition:enter-start="opacity-0 scale-95"
                                                        x-transition:enter-end="opacity-100 scale-100"
                                                        x-transition:leave="transition ease-in duration-75"
                                                        x-transition:leave-start="opacity-100 scale-100"
                                                        x-transition:leave-end="opacity-0 scale-95"
                                                        :style="`top: ${top}px; left: ${left}px;`"
                                                        class="fixed z-50 w-[152px] rounded-md bg-white border border-slate-200 shadow-lg ring-1 ring-black/5 py-1"
                                                    >
                                                        <a
                                                            href="{{ route('spm.word', ['spmDocument' => $document, 'paper' => 'A4']) }}"
                                                            data-export-download
                                                            data-export-label="Membuat dokumen Word (A4)..."
                                                            data-export-filename="Ceklis-SPM-{{ $document->id }}-A4.docx"
                                                            @click="open = false"
                                                            class="flex items-center justify-between px-3 py-2 text-xs text-slate-700 hover:bg-civic-50 hover:text-civic-800 transition"
                                                        >
                                                            <span class="font-semibold">Word (A4)</span>
                                                            @if ($document->ukuran_kertas === 'A4')
                                                                <span class="text-[10px] text-civic-600 font-semibold">Default</span>
                                                            @endif
                                                        </a>
                                                        <a
                                                            href="{{ route('spm.word', ['spmDocument' => $document, 'paper' => 'F4']) }}"
                                                            data-export-download
                                                            data-export-label="Membuat dokumen Word (F4)..."
                                                            data-export-filename="Ceklis-SPM-{{ $document->id }}-F4.docx"
                                                            @click="open = false"
                                                            class="flex items-center justify-between px-3 py-2 text-xs text-slate-700 hover:bg-civic-50 hover:text-civic-800 transition"
                                                        >
                                                            <span class="font-semibold">Word (F4)</span>
                                                            @if ($document->ukuran_kertas === 'F4')
                                                                <span class="text-[10px] text-civic-600 font-semibold">Default</span>
                                                            @endif
                                                        </a>
                                                    </div>
                                                </template>
                                            </div>

                                            <!-- Inline Delete Confirm -->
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
                                                    action="{{ route('spm.destroy', $document) }}"
                                                    data-loading-text="Menghapus dokumen SPM..."
                                                    class="inline-flex items-center gap-1"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        class="px-2 py-1.5 bg-rose-600 border border-transparent rounded text-xs font-semibold text-white hover:bg-rose-700 transition cursor-pointer"
                                                    >
                                                        Ya, Hapus
                                                    </button>
                                                    <button
                                                        type="button"
                                                        @click="confirming = false"
                                                        class="px-2 py-1.5 bg-white border border-slate-300 rounded text-xs font-semibold text-slate-700 hover:bg-slate-50 transition cursor-pointer"
                                                    >
                                                        Batal
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-500">
                                        @if ($search !== '' || $jenisSurat !== '')
                                            Tidak ada dokumen SPM yang cocok dengan pencarian atau filter Anda.
                                        @else
                                            Belum ada dokumen SPM yang tersimpan. Klik <strong>Buat Surat Baru</strong> untuk memulai.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($documents->hasPages())
                    <div class="px-4 py-3 border-t border-slate-200 bg-slate-50/70 rounded-b-lg">
                        {{ $documents->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
