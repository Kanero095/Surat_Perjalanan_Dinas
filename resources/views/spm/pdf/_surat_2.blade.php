@php
    use App\Support\SpmFormConfig;

    $ceklis = $data['ceklis'] ?? [];
    $itemTambahan = $data['item_tambahan'] ?? [];
    $kotakStatus = $data['kotak_status'] ?? [];
    $keuangan = $data['keuangan'] ?? [];
    $uraianPejabat = $data['uraian_pejabat'] ?? [];
    $footerNotes = SpmFormConfig::SURAT_2_FOOTER_NOTES;
@endphp

<!-- Judul Resmi Surat 2 -->
<div class="s2-title">CEKLIS PENERBITAN SPM</div>

<!-- Daftar Ceklis 26 Baris -->
<table class="s2-ceklis-table">
    <thead>
        <tr>
            <th colspan="3"></th>
            <th class="s2-box-head">A</th>
            <th class="s2-box-head">TA</th>
            <th class="s2-box-head">TP</th>
        </tr>
    </thead>
    <tbody>
        @foreach (SpmFormConfig::SURAT_2_ITEMS as $no => $label)
            @php
                $selected = (string) ($ceklis[$no] ?? $ceklis[(string) $no] ?? '');
            @endphp
            <tr>
                <td class="s2-no">{{ $no }}.</td>
                <td class="s2-label">{{ $label }}</td>
                <td class="s2-no-right">{{ $no }}.</td>
                <td class="s2-box-cell check-symbol">{!! $selected === 'A' ? '&#10003;' : '&nbsp;' !!}</td>
                <td class="s2-box-cell check-symbol">{!! $selected === 'TA' ? '&#10003;' : '&nbsp;' !!}</td>
                <td class="s2-box-cell check-symbol">{!! $selected === 'TP' ? '&#10003;' : '&nbsp;' !!}</td>
            </tr>
        @endforeach

        @foreach (SpmFormConfig::SURAT_2_OPTIONAL_ITEM_NUMBERS as $no)
            @php
                $selected = (string) ($ceklis[$no] ?? $ceklis[(string) $no] ?? '');
                $extraText = trim((string) ($itemTambahan[$no] ?? $itemTambahan[(string) $no] ?? ''));
            @endphp
            <tr>
                <td class="s2-no">{{ $no }}.</td>
                <td class="s2-label">{{ $extraText !== '' ? $extraText : "\u{00A0}" }}</td>
                <td class="s2-no-right">{{ $no }}.</td>
                <td class="s2-box-cell check-symbol">{!! $selected === 'A' ? '&#10003;' : '&nbsp;' !!}</td>
                <td class="s2-box-cell check-symbol">{!! $selected === 'TA' ? '&#10003;' : '&nbsp;' !!}</td>
                <td class="s2-box-cell check-symbol">{!! $selected === 'TP' ? '&#10003;' : '&nbsp;' !!}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<!-- 3 Kotak Status Kecil -->
<table class="s2-status-table">
    <thead>
        <tr>
            <th>SPP/SPM</th>
            <th>Perbaikan</th>
            <th>Paraf</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>{{ ($kotakStatus['spp_spm'] ?? '') !== '' ? $kotakStatus['spp_spm'] : "\u{00A0}" }}</td>
            <td>{{ ($kotakStatus['perbaikan'] ?? '') !== '' ? $kotakStatus['perbaikan'] : "\u{00A0}" }}</td>
            <td>{{ ($kotakStatus['paraf'] ?? '') !== '' ? $kotakStatus['paraf'] : "\u{00A0}" }}</td>
        </tr>
    </tbody>
</table>

<!-- Tabel Keuangan Surat 2 -->
<table class="s2-finance-table">
    <thead>
        <tr>
            <th rowspan="2" style="width: 28%;">Nama Kegiatan / Pekerjaan</th>
            <th rowspan="2" style="width: 16%;">Pagu Agg / Kontrak</th>
            <th colspan="4" style="width: 56%;">SPM (Rp.)</th>
        </tr>
        <tr>
            <th style="width: 14%;">Sebelumnya</th>
            <th style="width: 14%;">Sekarang</th>
            <th style="width: 14%;">Jumlah</th>
            <th style="width: 14%;">Sisa</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>{{ $keuangan['nama_kegiatan'] ?? '' }}</td>
            <td class="num-cell">{{ SpmFormConfig::formatRupiah($keuangan['pagu'] ?? 0) }}</td>
            <td class="num-cell">{{ SpmFormConfig::formatRupiah($keuangan['spm_sebelumnya'] ?? 0) }}</td>
            <td class="num-cell">{{ SpmFormConfig::formatRupiah($keuangan['spm_sekarang'] ?? 0) }}</td>
            <td class="num-cell num-bold">{{ SpmFormConfig::formatRupiah($keuangan['jumlah'] ?? 0) }}</td>
            <td class="num-cell num-bold">{{ SpmFormConfig::formatRupiah($keuangan['sisa'] ?? 0) }}</td>
        </tr>
    </tbody>
</table>

<!-- Tabel Pejabat Pemeriksa Surat 2 (Tanpa Kolom No) -->
<table class="s2-pejabat-table">
    <thead>
        <tr>
            <th style="width: 22%;">Pejabat Pemeriksa</th>
            <th style="width: 55%;">Uraian</th>
            <th style="width: 23%;">Tanda Tangan</th>
        </tr>
    </thead>
    <tbody>
        @foreach (SpmFormConfig::SURAT_2_PEJABAT as $key => $jabatan)
            <tr>
                <td>{{ $jabatan }}</td>
                <td>{!! nl2br(e($uraianPejabat[$key] ?? '')) !!}</td>
                <td>&nbsp;</td>
            </tr>
        @endforeach
    </tbody>
</table>

<!-- Blok Keterangan & Catatan Kaki Surat 2 -->
<div class="s2-footer">
    <table class="s2-footer-table">
        <tr>
            <td style="width: 14%;"><strong>Keterangan</strong></td>
            <td style="width: 2%;">:</td>
            <td style="width: 84%;">{{ $footerNotes['keterangan'] }}</td>
        </tr>
        <tr>
            <td><strong>Catatan</strong></td>
            <td>:</td>
            <td>
                @foreach ($footerNotes['catatan'] as $kode => $arti)
                    <div>{{ $kode }} = {{ $arti }}</div>
                @endforeach
            </td>
        </tr>
    </table>
    <div class="s2-bpjs-note">{{ $footerNotes['bpjs_note'] }}</div>
</div>
