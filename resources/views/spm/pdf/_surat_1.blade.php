@php
    use App\Support\SpmFormConfig;

    $kategoriTerpilih = $data['kategori'] ?? [];
    $ceklis = $data['ceklis'] ?? [];
    $kotakStatus = $data['kotak_status'] ?? [];
    $keuangan = $data['keuangan'] ?? [];
    $uraianPejabat = $data['uraian_pejabat'] ?? [];
@endphp

<!-- Judul Resmi Surat 1 -->
<div class="s1-title">
    <div>CEKLIS PENERBITAN SURAT PERINTAH MEMBAYAR (SPM)</div>
    <div>PERJALANAN DINAS, HONORARIUM</div>
</div>

<!-- Blok Kategori (3 Kotak Kiri Atas) -->
<table class="s1-kategori-table">
    @foreach (SpmFormConfig::SURAT_1_KATEGORI as $kategori)
        @php
            $isChecked = in_array($kategori, $kategoriTerpilih, true);
        @endphp
        <tr>
            <td style="width: 18px;">
                <span class="s1-kat-box check-symbol">{!! $isChecked ? '&#10003;' : '&nbsp;' !!}</span>
            </td>
            <td>{{ $kategori }}</td>
        </tr>
    @endforeach
</table>

<!-- Daftar Ceklis 18 Poin -->
<table class="s1-ceklis-table">
    @foreach (SpmFormConfig::SURAT_1_ITEMS as $no => $label)
        @php
            $selected = (string) ($ceklis[$no] ?? $ceklis[(string) $no] ?? '');
        @endphp
        <tr>
            <td class="s1-ceklis-no">{{ $no }}.</td>
            <td class="s1-ceklis-label">{{ $label }}</td>
            <td class="s1-ceklis-no-right">{{ $no }}.</td>
            <td class="s1-ceklis-opts">
                @foreach (array_keys(SpmFormConfig::CEKLIS_OPTIONS) as $opt)
                    <span class="{{ $selected === $opt ? 's1-opt-selected' : 's1-opt' }}">{{ $opt }}</span>@if (! $loop->last)<span class="s1-opt-sep">/</span>@endif
                @endforeach
            </td>
        </tr>
    @endforeach
</table>

<!-- 3 Kotak Status Kecil Rata Kanan -->
<div class="status-wrapper-table">
    <table class="status-box-table">
        <thead>
            <tr>
                <th>Cetak SPP/SPM</th>
                <th>Perbaikan</th>
                <th>Paraf</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ ($kotakStatus['cetak_spp_spm'] ?? '') !== '' ? $kotakStatus['cetak_spp_spm'] : "\u{00A0}" }}</td>
                <td>{{ ($kotakStatus['perbaikan'] ?? '') !== '' ? $kotakStatus['perbaikan'] : "\u{00A0}" }}</td>
                <td>{{ ($kotakStatus['paraf'] ?? '') !== '' ? $kotakStatus['paraf'] : "\u{00A0}" }}</td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Tabel Keuangan Surat 1 -->
<table class="finance-table">
    <thead>
        <tr>
            <th rowspan="2" style="width: 28%;">Kode Kegiatan / Nama Pekerjaan</th>
            <th rowspan="2" style="width: 15%;">Pagu Rekening Belanja / Kontrak</th>
            <th colspan="3" style="width: 42%;">SPM (Rp)</th>
            <th rowspan="2" style="width: 15%;">Sisa Dana (Rp)</th>
        </tr>
        <tr>
            <th style="width: 14%;">Sebelumnya</th>
            <th style="width: 14%;">Sekarang</th>
            <th style="width: 14%;">Jumlah</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>{{ $keuangan['kode_nama_kegiatan'] ?? '' }}</td>
            <td class="num-cell">{{ SpmFormConfig::formatRupiah($keuangan['pagu'] ?? 0) }}</td>
            <td class="num-cell">{{ SpmFormConfig::formatRupiah($keuangan['spm_sebelumnya'] ?? 0) }}</td>
            <td class="num-cell">{{ SpmFormConfig::formatRupiah($keuangan['spm_sekarang'] ?? 0) }}</td>
            <td class="num-cell num-bold">{{ SpmFormConfig::formatRupiah($keuangan['jumlah'] ?? 0) }}</td>
            <td class="num-cell num-bold">{{ SpmFormConfig::formatRupiah($keuangan['sisa'] ?? 0) }}</td>
        </tr>
    </tbody>
</table>

<!-- Tabel Pejabat Pemeriksa Surat 1 -->
<table class="pejabat-table">
    <thead>
        <tr>
            <th style="width: 5%;">No</th>
            <th style="width: 42%;">PEJABAT YANG MEMERIKSA</th>
            <th style="width: 33%;">URAIAN</th>
            <th style="width: 20%;">TANDA TANGAN</th>
        </tr>
    </thead>
    <tbody>
        @foreach (SpmFormConfig::SURAT_1_PEJABAT as $key => $jabatan)
            <tr class="s1-pejabat-row">
                <td style="text-align: center;">{{ $loop->iteration }}</td>
                <td>{{ $jabatan }}</td>
                <td>{!! nl2br(e($uraianPejabat[$key] ?? '')) !!}</td>
                <td>&nbsp;</td>
            </tr>
        @endforeach
    </tbody>
</table>
