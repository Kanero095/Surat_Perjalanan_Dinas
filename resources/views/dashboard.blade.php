@php
    use App\Support\SpmFormConfig;

    $badgeClasses = [
        'surat_1' => 'bg-civic-50 text-civic-800 border-civic-200',
        'surat_2' => 'bg-amber-50 text-amber-800 border-amber-200',
        'keduanya' => 'bg-teal-50 text-teal-800 border-teal-200',
    ];

    $totalDocs = max(1, $stats['total']);
    $pctSurat1 = round(($stats['surat_1'] / $totalDocs) * 100, 1);
    $pctSurat2 = round(($stats['surat_2'] / $totalDocs) * 100, 1);
    $pctKeduanya = round(($stats['keduanya'] / $totalDocs) * 100, 1);
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h1 class="text-lg font-bold text-slate-900 tracking-tight">
                        Selamat datang, {{ Auth::user()->name }}
                    </h1>
                    <span class="inline-flex items-center rounded border px-2 py-0.5 text-[11px] font-semibold {{ Auth::user()->isAdmin() ? 'bg-civic-50 text-civic-800 border-civic-200' : 'bg-slate-100 text-slate-700 border-slate-200' }}">
                        {{ Auth::user()->isAdmin() ? 'Administrator' : 'Staf Keuangan' }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">
                    Meja Kerja Ceklis Penerbitan SPM · Dinas Perumahan dan Kawasan Permukiman Prov. Sumsel
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('spm.create') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-civic-600 border border-transparent rounded-md font-semibold text-xs text-white shadow-xs hover:bg-civic-700 focus:outline-none focus:ring-2 focus:ring-civic-500 focus:ring-offset-2 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Buat Surat
                </a>

                <a href="{{ route('spm.index') }}"
                   class="inline-flex items-center px-3.5 py-2 bg-white border border-slate-300 rounded-md font-semibold text-xs text-slate-700 shadow-xs hover:bg-slate-50 hover:border-slate-400 transition">
                    Riwayat SPM
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-5">
            <!-- Unified Operational Strip: Quick Mode Launch + Volume Bar -->
            <div class="bg-white border border-slate-200 rounded-lg shadow-xs overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-slate-200">
                    <!-- Quick Mode Launchers -->
                    <div class="lg:col-span-8 p-4 sm:p-5">
                        <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-3">
                            Mulai Cepat Berdasarkan Jenis Surat
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <a href="{{ route('spm.create', ['mode' => 'surat_1']) }}"
                               class="group flex items-start gap-3 rounded-md border border-slate-200 bg-slate-50/50 p-3 hover:border-civic-500 hover:bg-civic-50/50 transition">
                                <span class="mt-0.5 h-8 w-8 rounded bg-civic-100 text-civic-700 font-numeric text-xs font-bold flex items-center justify-center shrink-0 group-hover:bg-civic-600 group-hover:text-white transition">
                                    S1
                                </span>
                                <div class="min-w-0">
                                    <div class="text-sm font-semibold text-slate-900 group-hover:text-civic-800">Surat 1</div>
                                    <div class="text-xs text-slate-500 mt-0.5">Perjalanan Dinas &amp; Honorarium (18 poin)</div>
                                </div>
                            </a>

                            <a href="{{ route('spm.create', ['mode' => 'surat_2']) }}"
                               class="group flex items-start gap-3 rounded-md border border-slate-200 bg-slate-50/50 p-3 hover:border-amber-500 hover:bg-amber-50/50 transition">
                                <span class="mt-0.5 h-8 w-8 rounded bg-amber-100 text-amber-800 font-numeric text-xs font-bold flex items-center justify-center shrink-0 group-hover:bg-amber-600 group-hover:text-white transition">
                                    S2
                                </span>
                                <div class="min-w-0">
                                    <div class="text-sm font-semibold text-slate-900 group-hover:text-amber-900">Surat 2</div>
                                    <div class="text-xs text-slate-500 mt-0.5">Belanja Barang &amp; Jasa (26 baris)</div>
                                </div>
                            </a>

                            <a href="{{ route('spm.create', ['mode' => 'keduanya']) }}"
                               class="group flex items-start gap-3 rounded-md border border-slate-200 bg-slate-50/50 p-3 hover:border-teal-500 hover:bg-teal-50/50 transition">
                                <span class="mt-0.5 h-8 w-8 rounded bg-teal-100 text-teal-800 font-numeric text-xs font-bold flex items-center justify-center shrink-0 group-hover:bg-teal-600 group-hover:text-white transition">
                                    1+2
                                </span>
                                <div class="min-w-0">
                                    <div class="text-sm font-semibold text-slate-900 group-hover:text-teal-900">Keduanya</div>
                                    <div class="text-xs text-slate-500 mt-0.5">Gabungan 2 halaman + Smart Auto-Sync</div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Compact Volume Telemetry -->
                    <div class="lg:col-span-4 p-4 sm:p-5 flex flex-col justify-between gap-3 bg-slate-50/40">
                        <div class="flex items-baseline justify-between">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Arsip Dokumen SPM</span>
                            <span class="font-numeric text-2xl font-bold text-slate-900">{{ $stats['total'] }}</span>
                        </div>

                        <!-- Proportional Distribution Bar -->
                        <div class="w-full h-2 rounded-full bg-slate-200 overflow-hidden flex">
                            @if ($stats['total'] > 0)
                                <div class="bg-civic-600 h-full" style="width: {{ $pctSurat1 }}%" title="Surat 1: {{ $stats['surat_1'] }}"></div>
                                <div class="bg-amber-500 h-full" style="width: {{ $pctSurat2 }}%" title="Surat 2: {{ $stats['surat_2'] }}"></div>
                                <div class="bg-teal-600 h-full" style="width: {{ $pctKeduanya }}%" title="Keduanya: {{ $stats['keduanya'] }}"></div>
                            @endif
                        </div>

                        <div class="grid grid-cols-3 gap-2 pt-1 text-xs">
                            <div class="flex items-center gap-1.5">
                                <span class="h-2 w-2 rounded-xs bg-civic-600 shrink-0"></span>
                                <span class="text-slate-600 truncate">S1:</span>
                                <span class="font-numeric font-semibold text-slate-900">{{ $stats['surat_1'] }}</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="h-2 w-2 rounded-xs bg-amber-500 shrink-0"></span>
                                <span class="text-slate-600 truncate">S2:</span>
                                <span class="font-numeric font-semibold text-slate-900">{{ $stats['surat_2'] }}</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="h-2 w-2 rounded-xs bg-teal-600 shrink-0"></span>
                                <span class="text-slate-600 truncate">Gab:</span>
                                <span class="font-numeric font-semibold text-slate-900">{{ $stats['keduanya'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Asymmetric Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <!-- Left (9 cols): Recent Documents Worktable -->
                <div class="lg:col-span-9 bg-white border border-slate-200 rounded-lg shadow-xs overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between gap-4">
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Dokumen SPM Terbaru</h2>
                            <p class="text-xs text-slate-500">5 berkas terakhir — langsung edit atau cetak ulang ke PDF/Word.</p>
                        </div>
                        <a href="{{ route('spm.index') }}" class="text-xs font-semibold text-civic-600 hover:text-civic-800 whitespace-nowrap">
                            Semua Riwayat &rarr;
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Tanggal</th>
                                    <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Jenis</th>
                                    <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Nama Kegiatan</th>
                                    <th scope="col" class="px-4 py-2.5 text-center text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Kertas</th>
                                    <th scope="col" class="px-4 py-2.5 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Pembuat</th>
                                    <th scope="col" class="px-4 py-2.5 text-right text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-100">
                                @forelse ($recentDocuments as $document)
                                    <tr class="hover:bg-civic-50/35 transition-colors">
                                        <td class="px-4 py-3 whitespace-nowrap font-numeric text-xs text-slate-500">
                                            {{ $document->created_at?->format('d/m/Y') }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="inline-flex items-center rounded border px-2 py-0.5 text-[11px] font-semibold {{ $badgeClasses[$document->jenis_surat] ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                                {{ SpmFormConfig::JENIS_SURAT_SHORT_LABELS[$document->jenis_surat] ?? $document->jenis_surat }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-sm font-medium text-slate-900 max-w-sm truncate">
                                            {{ $document->judul_ringkas }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-center">
                                            <span class="font-numeric inline-flex items-center rounded border border-slate-200 bg-slate-50 px-1.5 py-0.5 text-[11px] font-semibold text-slate-700">
                                                {{ $document->ukuran_kertas }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-xs text-slate-600">
                                            {{ $document->user?->name ?? '-' }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-right">
                                            <div class="inline-flex items-center justify-end gap-1.5">
                                                <a href="{{ route('spm.edit', $document) }}"
                                                   class="px-2.5 py-1 bg-white border border-slate-300 rounded text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                                    Edit
                                                </a>
                                                <a href="{{ route('spm.pdf', $document) }}"
                                                   data-export-download
                                                   data-export-label="Membuat file PDF ({{ $document->ukuran_kertas }})..."
                                                   data-export-filename="Ceklis-SPM-{{ $document->id }}-{{ $document->ukuran_kertas }}.pdf"
                                                   title="Unduh PDF ({{ $document->ukuran_kertas }})"
                                                   class="px-2 py-1 bg-rose-50 border border-rose-200 rounded text-xs font-semibold text-rose-700 hover:bg-rose-100 transition">
                                                    PDF
                                                </a>
                                                <a href="{{ route('spm.word', $document) }}"
                                                   data-export-download
                                                   data-export-label="Membuat file Word ({{ $document->ukuran_kertas }})..."
                                                   data-export-filename="Ceklis-SPM-{{ $document->id }}-{{ $document->ukuran_kertas }}.docx"
                                                   title="Unduh Word ({{ $document->ukuran_kertas }})"
                                                   class="px-2 py-1 bg-civic-50 border border-civic-200 rounded text-xs font-semibold text-civic-700 hover:bg-civic-100 transition">
                                                    Word
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">
                                            Belum ada dokumen SPM tersimpan. Pilih salah satu jenis surat di atas untuk membuat berkas pertama.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right (3 cols): Reference & Admin Panel -->
                <div class="lg:col-span-3 flex flex-col gap-4">
                    <div class="bg-white border border-slate-200 rounded-lg shadow-xs p-4 flex flex-col gap-3">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">Referensi Standar</h3>

                        <div class="flex flex-col gap-2 text-xs text-slate-600">
                            <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                                <span>Kertas A4</span>
                                <span class="font-numeric font-medium text-slate-800">210 × 297 mm</span>
                            </div>
                            <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                                <span>Kertas F4 (Folio)</span>
                                <span class="font-numeric font-medium text-slate-800">215 × 330 mm</span>
                            </div>
                            <div class="pt-1 flex flex-col gap-1.5">
                                <span class="font-semibold text-slate-700">Kode Status Ceklis:</span>
                                <div class="flex items-center gap-2">
                                    <span class="font-numeric inline-flex w-7 justify-center rounded bg-emerald-100 text-emerald-800 font-bold py-0.5 text-[11px]">A</span>
                                    <span>Ada / Lengkap</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="font-numeric inline-flex w-7 justify-center rounded bg-rose-100 text-rose-800 font-bold py-0.5 text-[11px]">TA</span>
                                    <span>Tidak Ada</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="font-numeric inline-flex w-7 justify-center rounded bg-slate-200 text-slate-700 font-bold py-0.5 text-[11px]">TP</span>
                                    <span>Tidak Perlu</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if (Auth::user()->isAdmin())
                        <div class="bg-civic-900 text-white border border-civic-800 rounded-lg shadow-xs p-4 flex flex-col gap-2.5">
                            <div class="text-[11px] font-semibold uppercase tracking-wider text-sky-300">Administrasi</div>
                            <p class="text-xs text-blue-100/90 leading-relaxed">
                                Registrasi publik dinonaktifkan. Tambah, ubah peran, atau reset kata sandi akun staf melalui panel Manajemen User.
                            </p>
                            <a href="{{ route('users.index') }}"
                               class="mt-1 inline-flex items-center justify-center px-3 py-2 bg-white text-civic-900 rounded-md text-xs font-bold hover:bg-blue-50 transition">
                                Buka Manajemen User &rarr;
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
