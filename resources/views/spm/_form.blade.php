@php
    use App\Support\SpmFormConfig;
    use Illuminate\Support\Js;

    $isEdit = isset($document) && $document !== null;
    $queryMode = (string) request()->query('mode', '');
    $defaultCreateMode = array_key_exists($queryMode, SpmFormConfig::JENIS_SURAT_OPTIONS) ? $queryMode : 'surat_1';

    $initialJenisSurat = old('jenis_surat', $document?->jenis_surat ?? $defaultCreateMode);
    $initialUkuranKertas = old('ukuran_kertas', $document?->ukuran_kertas ?? 'A4');

    $rawSurat1 = old('data_surat_1') !== null
        ? old('data_surat_1')
        : ($document?->data_surat_1 ?? null);

    $rawSurat2 = old('data_surat_2') !== null
        ? old('data_surat_2')
        : ($document?->data_surat_2 ?? null);

    $initialDataSurat1 = $rawSurat1 !== null
        ? SpmFormConfig::normalizeDataSurat1($rawSurat1)
        : SpmFormConfig::defaultDataSurat1();

    $initialDataSurat2 = $rawSurat2 !== null
        ? SpmFormConfig::normalizeDataSurat2($rawSurat2)
        : SpmFormConfig::defaultDataSurat2();

    $initializeManualFromDiff = ($isEdit && $document->jenis_surat === 'keduanya')
        || (old('jenis_surat') === 'keduanya');

    $initialState = [
        'jenisSurat' => $initialJenisSurat,
        'ukuranKertas' => $initialUkuranKertas,
        'dataSurat1' => $initialDataSurat1,
        'dataSurat2' => $initialDataSurat2,
        'initializeManualFromDiff' => $initializeManualFromDiff,
    ];

    $surat1Columns = [
        array_slice(SpmFormConfig::SURAT_1_ITEMS, 0, 9, true),
        array_slice(SpmFormConfig::SURAT_1_ITEMS, 9, 9, true),
    ];

    $surat2Left = array_slice(SpmFormConfig::SURAT_2_ITEMS, 0, 13, true);
    $surat2RightFixed = array_slice(SpmFormConfig::SURAT_2_ITEMS, 13, 11, true);
@endphp

<div x-data="spmForm({{ Js::from($initialState) }})" class="flex flex-col gap-5">
    @if ($errors->any())
        <div class="rounded-md bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800">
            <div class="font-bold mb-1">Mohon periksa kembali isian formulir berikut:</div>
            <ul class="list-disc list-inside flex flex-col gap-0.5 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Kontrol Atas: Mode Surat & Ukuran Kertas -->
    <div class="bg-white border border-slate-200 rounded-lg shadow-xs p-5 flex flex-col gap-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            <!-- Mode Surat -->
            <div class="lg:col-span-8 flex flex-col gap-2">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Mode Dokumen</span>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    @foreach (SpmFormConfig::JENIS_SURAT_OPTIONS as $value => $label)
                        <label
                            class="relative flex items-start gap-2.5 cursor-pointer rounded-md border p-3 transition"
                            :class="jenisSurat === '{{ $value }}' ? 'border-civic-600 bg-civic-50/70 ring-1 ring-civic-600' : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50/60'"
                        >
                            <input
                                type="radio"
                                name="jenis_surat"
                                value="{{ $value }}"
                                x-model="jenisSurat"
                                class="mt-0.5 text-civic-600 border-slate-300 focus:ring-civic-500"
                            />
                            <span class="flex flex-col leading-tight">
                                <span class="text-sm font-bold text-slate-900">{{ SpmFormConfig::JENIS_SURAT_SHORT_LABELS[$value] }}</span>
                                <span class="text-[11px] text-slate-500 mt-0.5">
                                    @if ($value === 'surat_1')
                                        Perjalanan Dinas / Honorarium
                                    @elseif ($value === 'surat_2')
                                        Belanja Barang &amp; Jasa
                                    @else
                                        Gabungan Surat 1 &amp; Surat 2
                                    @endif
                                </span>
                            </span>
                        </label>
                    @endforeach
                </div>
                <x-input-error class="mt-1" :messages="$errors->get('jenis_surat')" />
            </div>

            <!-- Ukuran Kertas -->
            <div class="lg:col-span-4 flex flex-col gap-2">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Ukuran Kertas Default</span>
                <div class="grid grid-cols-2 gap-2.5">
                    @foreach (SpmFormConfig::UKURAN_KERTAS_OPTIONS as $value => $label)
                        <label
                            class="relative flex items-start gap-2.5 cursor-pointer rounded-md border p-3 transition"
                            :class="ukuranKertas === '{{ $value }}' ? 'border-civic-600 bg-civic-50/70 ring-1 ring-civic-600' : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50/60'"
                        >
                            <input
                                type="radio"
                                name="ukuran_kertas"
                                value="{{ $value }}"
                                x-model="ukuranKertas"
                                class="mt-0.5 text-civic-600 border-slate-300 focus:ring-civic-500"
                            />
                            <span class="flex flex-col leading-tight">
                                <span class="font-numeric text-sm font-bold text-slate-900">{{ $value }}</span>
                                <span class="font-numeric text-[11px] text-slate-500 mt-0.5">
                                    {{ $value === 'A4' ? '210×297 mm' : '215×330 mm' }}
                                </span>
                            </span>
                        </label>
                    @endforeach
                </div>
                <x-input-error class="mt-1" :messages="$errors->get('ukuran_kertas')" />
            </div>
        </div>

        <div
            x-show="jenisSurat === 'keduanya'"
            x-cloak
            class="rounded-md bg-civic-50 border border-civic-200 px-3.5 py-2.5 text-xs text-civic-900 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2"
        >
            <div class="flex items-start gap-2">
                <svg class="w-4 h-4 mt-0.5 shrink-0 text-civic-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                </svg>
                <span>
                    <strong>Smart Auto-Sync Aktif:</strong> Nama Kegiatan, Pagu, SPM Sebelumnya, SPM Sekarang, dan Uraian 3 Pejabat pada <strong>Surat 1</strong> disalin otomatis ke <strong>Surat 2</strong> selama kolom Surat 2 belum diedit manual.
                </span>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
                <a href="#section-surat-1" class="px-2.5 py-1 rounded bg-white border border-civic-200 font-semibold text-civic-700 hover:bg-civic-100 transition">Ke Surat 1</a>
                <a href="#section-surat-2" class="px-2.5 py-1 rounded bg-white border border-amber-300 font-semibold text-amber-800 hover:bg-amber-50 transition">Ke Surat 2</a>
            </div>
        </div>
    </div>

    <!-- =================================================================== -->
    <!-- FORM SURAT 1 (Perjalanan Dinas, Honorarium)                         -->
    <!-- =================================================================== -->
    <fieldset
        id="section-surat-1"
        x-show="jenisSurat === 'surat_1' || jenisSurat === 'keduanya'"
        :disabled="jenisSurat === 'surat_2'"
        x-cloak
        class="bg-white border border-slate-200 rounded-lg shadow-xs overflow-hidden scroll-mt-20"
    >
        <!-- Header Surat 1 (Civic Blue Accent Strip) -->
        <div class="border-t-4 border-t-civic-600 bg-slate-50 border-b border-slate-200 px-5 py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <div class="flex items-center gap-2">
                    <span class="font-numeric inline-flex items-center rounded bg-civic-600 px-2 py-0.5 text-[11px] font-bold text-white uppercase">Surat 1</span>
                    <h2 class="text-sm font-bold text-slate-900">CEKLIS PENERBITAN SURAT PERINTAH MEMBAYAR (SPM)</h2>
                </div>
                <p class="mt-0.5 text-xs font-medium text-civic-800">PERJALANAN DINAS, HONORARIUM</p>
            </div>

            <div class="flex items-center gap-2">
                <span class="font-numeric inline-flex items-center rounded border border-civic-200 bg-civic-50 px-2.5 py-1 text-xs font-semibold text-civic-800"
                      x-text="s1FilledCount() + ' / 18 terisi'"></span>
            </div>
        </div>

        <div class="p-5 flex flex-col gap-6">
            <!-- Kategori Surat 1 -->
            <div class="flex flex-col gap-2">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Kategori (Blok Kiri Atas)</span>
                <div class="flex flex-wrap gap-2.5">
                    @foreach (SpmFormConfig::SURAT_1_KATEGORI as $kategori)
                        <label
                            class="inline-flex items-center gap-2 rounded-md border px-3 py-1.5 text-xs font-semibold cursor-pointer transition"
                            :class="s1.kategori.includes('{{ $kategori }}') ? 'border-civic-600 bg-civic-50 text-civic-900' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50'"
                        >
                            <input
                                type="checkbox"
                                name="data_surat_1[kategori][]"
                                value="{{ $kategori }}"
                                x-model="s1.kategori"
                                class="rounded border-slate-300 text-civic-600 focus:ring-civic-500"
                            />
                            <span>{{ $kategori }}</span>
                        </label>
                    @endforeach
                </div>
                <x-input-error class="mt-1" :messages="$errors->get('data_surat_1.kategori')" />
            </div>

            <!-- Daftar Ceklis 18 Poin — 2-Column High-Density Swiss Grid -->
            <div class="flex flex-col gap-3">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Daftar Ceklis Kelengkapan (18 Poin)</h3>
                        <p class="text-xs text-slate-500">Klik tombol <strong class="text-emerald-700">A</strong> (Ada), <strong class="text-rose-700">TA</strong> (Tidak Ada), atau <strong class="text-slate-700">TP</strong> (Tidak Perlu).</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5">
                        <button
                            type="button"
                            @click="setAllCeklis('s1', 'A')"
                            class="px-2.5 py-1 bg-emerald-50 border border-emerald-200 rounded text-xs font-semibold text-emerald-800 hover:bg-emerald-100 transition cursor-pointer"
                        >
                            Set Semua A
                        </button>
                        <button
                            type="button"
                            @click="setAllCeklis('s1', 'TP')"
                            class="px-2.5 py-1 bg-slate-100 border border-slate-300 rounded text-xs font-semibold text-slate-700 hover:bg-slate-200 transition cursor-pointer"
                        >
                            Set Semua TP
                        </button>
                        <button
                            type="button"
                            @click="setAllCeklis('s1', '')"
                            class="px-2.5 py-1 bg-white border border-slate-300 rounded text-xs font-semibold text-slate-600 hover:bg-slate-50 transition cursor-pointer"
                        >
                            Reset Ceklis
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
                    @foreach ($surat1Columns as $colItems)
                        <div class="border border-slate-200 rounded-md overflow-hidden divide-y divide-slate-100">
                            @foreach ($colItems as $no => $label)
                                <div class="flex items-center justify-between gap-2 px-3 py-2 bg-white hover:bg-civic-50/35 transition-colors">
                                    <div class="flex items-start gap-2 min-w-0">
                                        <span class="font-numeric text-xs font-semibold text-slate-400 w-5 text-right shrink-0 pt-0.5">{{ $no }}.</span>
                                        <span class="text-[13px] text-slate-800 leading-snug">{{ $label }}</span>
                                    </div>

                                    <div class="flex items-center gap-1 shrink-0">
                                        <div class="inline-flex rounded border border-slate-200 overflow-hidden bg-slate-50 p-0.5 gap-0.5">
                                            @foreach (array_keys(SpmFormConfig::CEKLIS_OPTIONS) as $opt)
                                                @php
                                                    $activeClass = match ($opt) {
                                                        'A' => 'bg-emerald-600 text-white shadow-xs',
                                                        'TA' => 'bg-rose-600 text-white shadow-xs',
                                                        default => 'bg-slate-600 text-white shadow-xs',
                                                    };
                                                @endphp
                                                <label
                                                    class="font-numeric inline-flex items-center justify-center min-w-[32px] h-7 px-1.5 rounded-xs text-[11px] font-bold cursor-pointer select-none transition"
                                                    :class="s1.ceklis['{{ $no }}'] === '{{ $opt }}' ? '{{ $activeClass }}' : 'text-slate-500 hover:bg-white hover:text-slate-800'"
                                                >
                                                    <input
                                                        type="radio"
                                                        name="data_surat_1[ceklis][{{ $no }}]"
                                                        value="{{ $opt }}"
                                                        x-model="s1.ceklis['{{ $no }}']"
                                                        class="sr-only"
                                                    />
                                                    <span>{{ $opt }}</span>
                                                </label>
                                            @endforeach
                                        </div>

                                        <button
                                            type="button"
                                            x-show="s1.ceklis['{{ $no }}'] !== ''"
                                            @click="clearCeklisItem('s1', {{ $no }})"
                                            title="Bersihkan baris {{ $no }}"
                                            class="w-6 h-7 inline-flex items-center justify-center rounded text-xs font-bold text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition cursor-pointer"
                                        >
                                            &times;
                                        </button>
                                        <span x-show="s1.ceklis['{{ $no }}'] === ''" class="w-6 h-7 inline-block"></span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- 3 Kotak Status Surat 1 -->
            <div class="border-t border-slate-200 pt-5 flex flex-col gap-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-600">Kotak Status (Opsional)</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                    <div>
                        <x-input-label for="s1_cetak_spp_spm" value="Cetak SPP/SPM" />
                        <x-text-input
                            id="s1_cetak_spp_spm"
                            name="data_surat_1[kotak_status][cetak_spp_spm]"
                            type="text"
                            class="mt-1 block w-full"
                            x-model="s1.kotak_status.cetak_spp_spm"
                            placeholder="Opsional..."
                        />
                    </div>
                    <div>
                        <x-input-label for="s1_perbaikan" value="Perbaikan" />
                        <x-text-input
                            id="s1_perbaikan"
                            name="data_surat_1[kotak_status][perbaikan]"
                            type="text"
                            class="mt-1 block w-full"
                            x-model="s1.kotak_status.perbaikan"
                            placeholder="Opsional..."
                        />
                    </div>
                    <div>
                        <x-input-label for="s1_paraf" value="Paraf" />
                        <x-text-input
                            id="s1_paraf"
                            name="data_surat_1[kotak_status][paraf]"
                            type="text"
                            class="mt-1 block w-full"
                            x-model="s1.kotak_status.paraf"
                            placeholder="Opsional..."
                        />
                    </div>
                </div>
            </div>

            <!-- Keuangan Surat 1 (Swiss Financial Ledger) -->
            <div class="border-t border-slate-200 pt-5 flex flex-col gap-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-600">Rincian Kegiatan &amp; Keuangan (Surat 1)</h3>

                <div>
                    <x-input-label for="s1_kode_nama_kegiatan" value="Kode Kegiatan / Nama Pekerjaan *" />
                    <x-text-input
                        id="s1_kode_nama_kegiatan"
                        name="data_surat_1[keuangan][kode_nama_kegiatan]"
                        type="text"
                        class="mt-1 block w-full"
                        x-model="s1.keuangan.kode_nama_kegiatan"
                        @input="onSurat1Input('kegiatan')"
                        required
                        placeholder="Contoh: 1.04.01.2.02.0001 - Belanja Perjalanan Dinas Biasa"
                    />
                    <x-input-error class="mt-1.5" :messages="$errors->get('data_surat_1.keuangan.kode_nama_kegiatan')" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
                    <div>
                        <x-input-label for="s1_pagu" value="Pagu Rekening Belanja / Kontrak (Rp)" />
                        <x-text-input
                            id="s1_pagu"
                            name="data_surat_1[keuangan][pagu]"
                            type="number"
                            min="0"
                            step="any"
                            class="mt-1 block w-full font-numeric"
                            x-model="s1.keuangan.pagu"
                            @input="onSurat1Input('pagu')"
                        />
                        <p class="mt-1 font-numeric text-xs text-slate-500" x-text="formatRupiah(s1.keuangan.pagu)"></p>
                        <x-input-error class="mt-1" :messages="$errors->get('data_surat_1.keuangan.pagu')" />
                    </div>

                    <div>
                        <x-input-label for="s1_spm_sebelumnya" value="SPM Sebelumnya (Rp)" />
                        <x-text-input
                            id="s1_spm_sebelumnya"
                            name="data_surat_1[keuangan][spm_sebelumnya]"
                            type="number"
                            min="0"
                            step="any"
                            class="mt-1 block w-full font-numeric"
                            x-model="s1.keuangan.spm_sebelumnya"
                            @input="onSurat1Input('spm_sebelumnya')"
                        />
                        <p class="mt-1 font-numeric text-xs text-slate-500" x-text="formatRupiah(s1.keuangan.spm_sebelumnya)"></p>
                        <x-input-error class="mt-1" :messages="$errors->get('data_surat_1.keuangan.spm_sebelumnya')" />
                    </div>

                    <div>
                        <x-input-label for="s1_spm_sekarang" value="SPM Sekarang (Rp)" />
                        <x-text-input
                            id="s1_spm_sekarang"
                            name="data_surat_1[keuangan][spm_sekarang]"
                            type="number"
                            min="0"
                            step="any"
                            class="mt-1 block w-full font-numeric"
                            x-model="s1.keuangan.spm_sekarang"
                            @input="onSurat1Input('spm_sekarang')"
                        />
                        <p class="mt-1 font-numeric text-xs text-slate-500" x-text="formatRupiah(s1.keuangan.spm_sekarang)"></p>
                        <x-input-error class="mt-1" :messages="$errors->get('data_surat_1.keuangan.spm_sekarang')" />
                    </div>
                </div>

                <!-- Read-only Calculated Ledger Strip Surat 1 -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="rounded-md border border-slate-200 bg-slate-50 px-4 py-3 flex items-center justify-between gap-4">
                        <div>
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Jumlah SPM</div>
                            <div class="text-[11px] text-slate-400">Sebelumnya + Sekarang</div>
                        </div>
                        <div class="font-numeric text-lg font-bold text-slate-900" x-text="formatRupiah(s1Jumlah())"></div>
                    </div>

                    <div
                        class="rounded-md border px-4 py-3 flex items-center justify-between gap-4 transition-colors"
                        :class="s1Sisa() < 0 ? 'border-rose-300 bg-rose-50' : 'border-emerald-200 bg-emerald-50/70'"
                    >
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-wider" :class="s1Sisa() < 0 ? 'text-rose-700' : 'text-emerald-700'">
                                Sisa Dana
                            </div>
                            <div class="text-[11px]" :class="s1Sisa() < 0 ? 'text-rose-600' : 'text-emerald-700'">
                                Pagu - Jumlah SPM
                            </div>
                        </div>
                        <div class="font-numeric text-lg font-bold" :class="s1Sisa() < 0 ? 'text-rose-800' : 'text-emerald-900'" x-text="formatRupiah(s1Sisa())"></div>
                    </div>
                </div>
            </div>

            <!-- Pejabat Pemeriksa Surat 1 -->
            <div class="border-t border-slate-200 pt-5 flex flex-col gap-3.5">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-600">Uraian Pejabat Pemeriksa (Surat 1)</h3>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-3.5">
                    @foreach (SpmFormConfig::SURAT_1_PEJABAT as $key => $jabatan)
                        <div class="flex flex-col">
                            <x-input-label :for="'s1_pejabat_'.$key" :value="$loop->iteration.'. '.$jabatan" class="min-h-[2.25rem]" />
                            <textarea
                                id="s1_pejabat_{{ $key }}"
                                name="data_surat_1[uraian_pejabat][{{ $key }}]"
                                rows="2"
                                x-model="s1.uraian_pejabat.{{ $key }}"
                                @input="onSurat1Input('{{ $key }}')"
                                placeholder="Catatan / uraian (opsional)..."
                                class="mt-1.5 block w-full rounded-md border-slate-300 shadow-xs text-sm focus:border-civic-600 focus:ring-civic-600/20 focus:ring-2"
                            ></textarea>
                            <x-input-error class="mt-1" :messages="$errors->get('data_surat_1.uraian_pejabat.'.$key)" />
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </fieldset>

    <!-- =================================================================== -->
    <!-- FORM SURAT 2 (Belanja Barang dan Jasa)                              -->
    <!-- =================================================================== -->
    <fieldset
        id="section-surat-2"
        x-show="jenisSurat === 'surat_2' || jenisSurat === 'keduanya'"
        :disabled="jenisSurat === 'surat_1'"
        x-cloak
        class="bg-white border border-slate-200 rounded-lg shadow-xs overflow-hidden scroll-mt-20"
    >
        <!-- Header Surat 2 (Signal Amber Accent Strip) -->
        <div class="border-t-4 border-t-amber-600 bg-slate-50 border-b border-slate-200 px-5 py-3.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="font-numeric inline-flex items-center rounded bg-amber-600 px-2 py-0.5 text-[11px] font-bold text-white uppercase">Surat 2</span>
                    <h2 class="text-sm font-bold text-slate-900">CEKLIS PENERBITAN SPM</h2>
                </div>
                <p class="mt-0.5 text-xs font-medium text-amber-800">Belanja Barang dan Jasa</p>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <span class="font-numeric inline-flex items-center rounded border border-amber-200 bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800"
                      x-text="s2FilledCount() + ' / 26 terisi'"></span>

                <div x-show="jenisSurat === 'keduanya'" class="flex items-center gap-2">
                    <span
                        x-show="justSynced"
                        x-transition
                        class="inline-flex items-center rounded border border-emerald-200 bg-emerald-50 px-2 py-1 text-[11px] font-semibold text-emerald-700"
                    >
                        Tersinkron
                    </span>

                    <button
                        type="button"
                        @click="resyncFromSurat1()"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-amber-300 rounded-md text-xs font-semibold text-amber-900 hover:bg-amber-50 focus:outline-none focus:ring-2 focus:ring-amber-500/40 transition cursor-pointer"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                        Sinkronkan ulang dari Surat 1
                    </button>
                </div>
            </div>
        </div>

        <div class="p-5 flex flex-col gap-6">
            <!-- Daftar Ceklis 26 Baris — 2-Column High-Density Swiss Grid -->
            <div class="flex flex-col gap-3">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Daftar Ceklis Kelengkapan (26 Baris)</h3>
                        <p class="text-xs text-slate-500">Baris 1–24 tetap, baris 25–26 dapat diisi teks opsional sesuai kebutuhan.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5">
                        <button
                            type="button"
                            @click="setAllCeklis('s2', 'A')"
                            class="px-2.5 py-1 bg-emerald-50 border border-emerald-200 rounded text-xs font-semibold text-emerald-800 hover:bg-emerald-100 transition cursor-pointer"
                        >
                            Set Semua A
                        </button>
                        <button
                            type="button"
                            @click="setAllCeklis('s2', 'TP')"
                            class="px-2.5 py-1 bg-slate-100 border border-slate-300 rounded text-xs font-semibold text-slate-700 hover:bg-slate-200 transition cursor-pointer"
                        >
                            Set Semua TP
                        </button>
                        <button
                            type="button"
                            @click="setAllCeklis('s2', '')"
                            class="px-2.5 py-1 bg-white border border-slate-300 rounded text-xs font-semibold text-slate-600 hover:bg-slate-50 transition cursor-pointer"
                        >
                            Reset Ceklis
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
                    <!-- Left Column: Items 1-13 -->
                    <div class="border border-slate-200 rounded-md overflow-hidden divide-y divide-slate-100">
                        @foreach ($surat2Left as $no => $label)
                            <div class="flex items-center justify-between gap-2 px-3 py-2 bg-white hover:bg-amber-50/35 transition-colors">
                                <div class="flex items-start gap-2 min-w-0">
                                    <span class="font-numeric text-xs font-semibold text-slate-400 w-5 text-right shrink-0 pt-0.5">{{ $no }}.</span>
                                    <span class="text-[13px] text-slate-800 leading-snug">{{ $label }}</span>
                                </div>

                                <div class="flex items-center gap-1 shrink-0">
                                    <div class="inline-flex rounded border border-slate-200 overflow-hidden bg-slate-50 p-0.5 gap-0.5">
                                        @foreach (array_keys(SpmFormConfig::CEKLIS_OPTIONS) as $opt)
                                            @php
                                                $activeClass = match ($opt) {
                                                    'A' => 'bg-emerald-600 text-white shadow-xs',
                                                    'TA' => 'bg-rose-600 text-white shadow-xs',
                                                    default => 'bg-slate-600 text-white shadow-xs',
                                                };
                                            @endphp
                                            <label
                                                class="font-numeric inline-flex items-center justify-center min-w-[32px] h-7 px-1.5 rounded-xs text-[11px] font-bold cursor-pointer select-none transition"
                                                :class="s2.ceklis['{{ $no }}'] === '{{ $opt }}' ? '{{ $activeClass }}' : 'text-slate-500 hover:bg-white hover:text-slate-800'"
                                            >
                                                <input
                                                    type="radio"
                                                    name="data_surat_2[ceklis][{{ $no }}]"
                                                    value="{{ $opt }}"
                                                    x-model="s2.ceklis['{{ $no }}']"
                                                    class="sr-only"
                                                />
                                                <span>{{ $opt }}</span>
                                            </label>
                                        @endforeach
                                    </div>

                                    <button
                                        type="button"
                                        x-show="s2.ceklis['{{ $no }}'] !== ''"
                                        @click="clearCeklisItem('s2', {{ $no }})"
                                        title="Bersihkan baris {{ $no }}"
                                        class="w-6 h-7 inline-flex items-center justify-center rounded text-xs font-bold text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition cursor-pointer"
                                    >
                                        &times;
                                    </button>
                                    <span x-show="s2.ceklis['{{ $no }}'] === ''" class="w-6 h-7 inline-block"></span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Right Column: Items 14-24 + Optional 25-26 -->
                    <div class="border border-slate-200 rounded-md overflow-hidden divide-y divide-slate-100">
                        @foreach ($surat2RightFixed as $no => $label)
                            <div class="flex items-center justify-between gap-2 px-3 py-2 bg-white hover:bg-amber-50/35 transition-colors">
                                <div class="flex items-start gap-2 min-w-0">
                                    <span class="font-numeric text-xs font-semibold text-slate-400 w-5 text-right shrink-0 pt-0.5">{{ $no }}.</span>
                                    <span class="text-[13px] text-slate-800 leading-snug">{{ $label }}</span>
                                </div>

                                <div class="flex items-center gap-1 shrink-0">
                                    <div class="inline-flex rounded border border-slate-200 overflow-hidden bg-slate-50 p-0.5 gap-0.5">
                                        @foreach (array_keys(SpmFormConfig::CEKLIS_OPTIONS) as $opt)
                                            @php
                                                $activeClass = match ($opt) {
                                                    'A' => 'bg-emerald-600 text-white shadow-xs',
                                                    'TA' => 'bg-rose-600 text-white shadow-xs',
                                                    default => 'bg-slate-600 text-white shadow-xs',
                                                };
                                            @endphp
                                            <label
                                                class="font-numeric inline-flex items-center justify-center min-w-[32px] h-7 px-1.5 rounded-xs text-[11px] font-bold cursor-pointer select-none transition"
                                                :class="s2.ceklis['{{ $no }}'] === '{{ $opt }}' ? '{{ $activeClass }}' : 'text-slate-500 hover:bg-white hover:text-slate-800'"
                                            >
                                                <input
                                                    type="radio"
                                                    name="data_surat_2[ceklis][{{ $no }}]"
                                                    value="{{ $opt }}"
                                                    x-model="s2.ceklis['{{ $no }}']"
                                                    class="sr-only"
                                                />
                                                <span>{{ $opt }}</span>
                                            </label>
                                        @endforeach
                                    </div>

                                    <button
                                        type="button"
                                        x-show="s2.ceklis['{{ $no }}'] !== ''"
                                        @click="clearCeklisItem('s2', {{ $no }})"
                                        title="Bersihkan baris {{ $no }}"
                                        class="w-6 h-7 inline-flex items-center justify-center rounded text-xs font-bold text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition cursor-pointer"
                                    >
                                        &times;
                                    </button>
                                    <span x-show="s2.ceklis['{{ $no }}'] === ''" class="w-6 h-7 inline-block"></span>
                                </div>
                            </div>
                        @endforeach

                        @foreach (SpmFormConfig::SURAT_2_OPTIONAL_ITEM_NUMBERS as $no)
                            <div class="flex items-center justify-between gap-2 px-3 py-1.5 bg-amber-50/30 hover:bg-amber-50/60 transition-colors">
                                <div class="flex items-center gap-2 flex-1 min-w-0">
                                    <span class="font-numeric text-xs font-semibold text-amber-700 w-5 text-right shrink-0">{{ $no }}.</span>
                                    <input
                                        type="text"
                                        name="data_surat_2[item_tambahan][{{ $no }}]"
                                        x-model="s2.item_tambahan['{{ $no }}']"
                                        placeholder="Item tambahan opsional (baris {{ $no }})..."
                                        class="w-full py-1 px-2 rounded border-slate-300 bg-white text-xs text-slate-800 focus:border-civic-600 focus:ring-civic-600/20 focus:ring-2"
                                    />
                                </div>

                                <div class="flex items-center gap-1 shrink-0">
                                    <div class="inline-flex rounded border border-slate-200 overflow-hidden bg-slate-50 p-0.5 gap-0.5">
                                        @foreach (array_keys(SpmFormConfig::CEKLIS_OPTIONS) as $opt)
                                            @php
                                                $activeClass = match ($opt) {
                                                    'A' => 'bg-emerald-600 text-white shadow-xs',
                                                    'TA' => 'bg-rose-600 text-white shadow-xs',
                                                    default => 'bg-slate-600 text-white shadow-xs',
                                                };
                                            @endphp
                                            <label
                                                class="font-numeric inline-flex items-center justify-center min-w-[32px] h-7 px-1.5 rounded-xs text-[11px] font-bold cursor-pointer select-none transition"
                                                :class="s2.ceklis['{{ $no }}'] === '{{ $opt }}' ? '{{ $activeClass }}' : 'text-slate-500 hover:bg-white hover:text-slate-800'"
                                            >
                                                <input
                                                    type="radio"
                                                    name="data_surat_2[ceklis][{{ $no }}]"
                                                    value="{{ $opt }}"
                                                    x-model="s2.ceklis['{{ $no }}']"
                                                    class="sr-only"
                                                />
                                                <span>{{ $opt }}</span>
                                            </label>
                                        @endforeach
                                    </div>

                                    <button
                                        type="button"
                                        x-show="s2.ceklis['{{ $no }}'] !== ''"
                                        @click="clearCeklisItem('s2', {{ $no }})"
                                        title="Bersihkan baris {{ $no }}"
                                        class="w-6 h-7 inline-flex items-center justify-center rounded text-xs font-bold text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition cursor-pointer"
                                    >
                                        &times;
                                    </button>
                                    <span x-show="s2.ceklis['{{ $no }}'] === ''" class="w-6 h-7 inline-block"></span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- 3 Kotak Status Surat 2 -->
            <div class="border-t border-slate-200 pt-5 flex flex-col gap-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-600">Kotak Status (Opsional)</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                    <div>
                        <x-input-label for="s2_spp_spm" value="SPP/SPM" />
                        <x-text-input
                            id="s2_spp_spm"
                            name="data_surat_2[kotak_status][spp_spm]"
                            type="text"
                            class="mt-1 block w-full"
                            x-model="s2.kotak_status.spp_spm"
                            placeholder="Opsional..."
                        />
                    </div>
                    <div>
                        <x-input-label for="s2_perbaikan" value="Perbaikan" />
                        <x-text-input
                            id="s2_perbaikan"
                            name="data_surat_2[kotak_status][perbaikan]"
                            type="text"
                            class="mt-1 block w-full"
                            x-model="s2.kotak_status.perbaikan"
                            placeholder="Opsional..."
                        />
                    </div>
                    <div>
                        <x-input-label for="s2_paraf" value="Paraf" />
                        <x-text-input
                            id="s2_paraf"
                            name="data_surat_2[kotak_status][paraf]"
                            type="text"
                            class="mt-1 block w-full"
                            x-model="s2.kotak_status.paraf"
                            placeholder="Opsional..."
                        />
                    </div>
                </div>
            </div>

            <!-- Keuangan Surat 2 -->
            <div class="border-t border-slate-200 pt-5 flex flex-col gap-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-600">Rincian Kegiatan &amp; Keuangan (Surat 2)</h3>

                <div>
                    <div class="flex items-center justify-between gap-2">
                        <x-input-label for="s2_nama_kegiatan" value="Nama Kegiatan / Pekerjaan *" />
                        <span
                            x-show="jenisSurat === 'keduanya'"
                            class="inline-flex items-center rounded border px-2 py-0.5 text-[10px] font-semibold"
                            :class="manualEdited.kegiatan ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200'"
                            x-text="manualEdited.kegiatan ? 'Diedit manual' : 'Auto-sync Surat 1'"
                        ></span>
                    </div>
                    <x-text-input
                        id="s2_nama_kegiatan"
                        name="data_surat_2[keuangan][nama_kegiatan]"
                        type="text"
                        class="mt-1 block w-full"
                        x-model="s2.keuangan.nama_kegiatan"
                        @input="onSurat2Input('kegiatan')"
                        required
                        placeholder="Contoh: Pengadaan Peralatan Kantor Dinas Perkim"
                    />
                    <x-input-error class="mt-1.5" :messages="$errors->get('data_surat_2.keuangan.nama_kegiatan')" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <x-input-label for="s2_pagu" value="Pagu Agg / Kontrak (Rp)" />
                            <span
                                x-show="jenisSurat === 'keduanya'"
                                class="inline-flex items-center rounded border px-1.5 py-0.5 text-[10px] font-semibold"
                                :class="manualEdited.pagu ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200'"
                                x-text="manualEdited.pagu ? 'Manual' : 'Sync'"
                            ></span>
                        </div>
                        <x-text-input
                            id="s2_pagu"
                            name="data_surat_2[keuangan][pagu]"
                            type="number"
                            min="0"
                            step="any"
                            class="mt-1 block w-full font-numeric"
                            x-model="s2.keuangan.pagu"
                            @input="onSurat2Input('pagu')"
                        />
                        <p class="mt-1 font-numeric text-xs text-slate-500" x-text="formatRupiah(s2.keuangan.pagu)"></p>
                        <x-input-error class="mt-1" :messages="$errors->get('data_surat_2.keuangan.pagu')" />
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <x-input-label for="s2_spm_sebelumnya" value="SPM Sebelumnya (Rp)" />
                            <span
                                x-show="jenisSurat === 'keduanya'"
                                class="inline-flex items-center rounded border px-1.5 py-0.5 text-[10px] font-semibold"
                                :class="manualEdited.spm_sebelumnya ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200'"
                                x-text="manualEdited.spm_sebelumnya ? 'Manual' : 'Sync'"
                            ></span>
                        </div>
                        <x-text-input
                            id="s2_spm_sebelumnya"
                            name="data_surat_2[keuangan][spm_sebelumnya]"
                            type="number"
                            min="0"
                            step="any"
                            class="mt-1 block w-full font-numeric"
                            x-model="s2.keuangan.spm_sebelumnya"
                            @input="onSurat2Input('spm_sebelumnya')"
                        />
                        <p class="mt-1 font-numeric text-xs text-slate-500" x-text="formatRupiah(s2.keuangan.spm_sebelumnya)"></p>
                        <x-input-error class="mt-1" :messages="$errors->get('data_surat_2.keuangan.spm_sebelumnya')" />
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <x-input-label for="s2_spm_sekarang" value="SPM Sekarang (Rp)" />
                            <span
                                x-show="jenisSurat === 'keduanya'"
                                class="inline-flex items-center rounded border px-1.5 py-0.5 text-[10px] font-semibold"
                                :class="manualEdited.spm_sekarang ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200'"
                                x-text="manualEdited.spm_sekarang ? 'Manual' : 'Sync'"
                            ></span>
                        </div>
                        <x-text-input
                            id="s2_spm_sekarang"
                            name="data_surat_2[keuangan][spm_sekarang]"
                            type="number"
                            min="0"
                            step="any"
                            class="mt-1 block w-full font-numeric"
                            x-model="s2.keuangan.spm_sekarang"
                            @input="onSurat2Input('spm_sekarang')"
                        />
                        <p class="mt-1 font-numeric text-xs text-slate-500" x-text="formatRupiah(s2.keuangan.spm_sekarang)"></p>
                        <x-input-error class="mt-1" :messages="$errors->get('data_surat_2.keuangan.spm_sekarang')" />
                    </div>
                </div>

                <!-- Read-only Calculated Ledger Strip Surat 2 -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="rounded-md border border-slate-200 bg-slate-50 px-4 py-3 flex items-center justify-between gap-4">
                        <div>
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Jumlah</div>
                            <div class="text-[11px] text-slate-400">Sebelumnya + Sekarang</div>
                        </div>
                        <div class="font-numeric text-lg font-bold text-slate-900" x-text="formatRupiah(s2Jumlah())"></div>
                    </div>

                    <div
                        class="rounded-md border px-4 py-3 flex items-center justify-between gap-4 transition-colors"
                        :class="s2Sisa() < 0 ? 'border-rose-300 bg-rose-50' : 'border-emerald-200 bg-emerald-50/70'"
                    >
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-wider" :class="s2Sisa() < 0 ? 'text-rose-700' : 'text-emerald-700'">
                                Sisa
                            </div>
                            <div class="text-[11px]" :class="s2Sisa() < 0 ? 'text-rose-600' : 'text-emerald-700'">
                                Pagu - Jumlah
                            </div>
                        </div>
                        <div class="font-numeric text-lg font-bold" :class="s2Sisa() < 0 ? 'text-rose-800' : 'text-emerald-900'" x-text="formatRupiah(s2Sisa())"></div>
                    </div>
                </div>
            </div>

            <!-- Pejabat Pemeriksa Surat 2 -->
            <div class="border-t border-slate-200 pt-5 flex flex-col gap-3.5">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-600">Uraian Pejabat Pemeriksa (Surat 2)</h3>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-3.5">
                    @foreach (SpmFormConfig::SURAT_2_PEJABAT as $key => $jabatan)
                        <div class="flex flex-col">
                            <div class="flex items-center justify-between gap-2">
                                <x-input-label :for="'s2_pejabat_'.$key" :value="$jabatan" />
                                <span
                                    x-show="jenisSurat === 'keduanya'"
                                    class="inline-flex items-center rounded border px-1.5 py-0.5 text-[10px] font-semibold"
                                    :class="manualEdited.{{ $key }} ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200'"
                                    x-text="manualEdited.{{ $key }} ? 'Manual' : 'Sync'"
                                ></span>
                            </div>
                            <textarea
                                id="s2_pejabat_{{ $key }}"
                                name="data_surat_2[uraian_pejabat][{{ $key }}]"
                                rows="2"
                                x-model="s2.uraian_pejabat.{{ $key }}"
                                @input="onSurat2Input('{{ $key }}')"
                                placeholder="Catatan / uraian (opsional)..."
                                class="mt-1.5 block w-full rounded-md border-slate-300 shadow-xs text-sm focus:border-civic-600 focus:ring-civic-600/20 focus:ring-2"
                            ></textarea>
                            <x-input-error class="mt-1" :messages="$errors->get('data_surat_2.uraian_pejabat.'.$key)" />
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Referensi Catatan Kaki Surat 2 -->
            <div class="rounded-md bg-slate-50 border border-slate-200 px-4 py-3 text-xs text-slate-600 flex flex-col gap-1">
                <div><strong class="text-slate-800">Keterangan :</strong> {{ SpmFormConfig::SURAT_2_FOOTER_NOTES['keterangan'] }}</div>
                <div>
                    <strong class="text-slate-800">Catatan :</strong>
                    A = {{ SpmFormConfig::SURAT_2_FOOTER_NOTES['catatan']['A'] }} &middot;
                    TA = {{ SpmFormConfig::SURAT_2_FOOTER_NOTES['catatan']['TA'] }} &middot;
                    TP = {{ SpmFormConfig::SURAT_2_FOOTER_NOTES['catatan']['TP'] }}
                </div>
                <div class="font-medium text-slate-700">{{ SpmFormConfig::SURAT_2_FOOTER_NOTES['bpjs_note'] }}</div>
            </div>
        </div>
    </fieldset>

    <!-- Sticky Operational Summary & Action Bar -->
    <div class="sticky bottom-3 z-30 bg-white/95 backdrop-blur-xs border border-slate-300 rounded-lg shadow-md px-4 sm:px-5 py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs">
            <span class="font-numeric inline-flex items-center rounded bg-civic-900 text-white px-2 py-0.5 font-semibold" x-text="ukuranKertas"></span>

            <div x-show="jenisSurat === 'surat_1' || jenisSurat === 'keduanya'" class="flex items-center gap-1.5">
                <span class="text-slate-500">Sisa S1:</span>
                <span class="font-numeric font-bold" :class="s1Sisa() < 0 ? 'text-rose-700' : 'text-emerald-700'" x-text="formatRupiah(s1Sisa())"></span>
            </div>

            <div x-show="jenisSurat === 'surat_2' || jenisSurat === 'keduanya'" class="flex items-center gap-1.5">
                <span class="text-slate-500">Sisa S2:</span>
                <span class="font-numeric font-bold" :class="s2Sisa() < 0 ? 'text-rose-700' : 'text-emerald-700'" x-text="formatRupiah(s2Sisa())"></span>
            </div>
        </div>

        <div class="flex items-center justify-end gap-2.5 shrink-0">
            <a href="{{ route('spm.index') }}"
               class="inline-flex items-center px-3.5 py-2 bg-white border border-slate-300 rounded-md font-semibold text-xs text-slate-700 hover:bg-slate-50 transition">
                Batal
            </a>

            <x-primary-button>
                {{ $submitLabel }}
            </x-primary-button>
        </div>
    </div>
</div>
