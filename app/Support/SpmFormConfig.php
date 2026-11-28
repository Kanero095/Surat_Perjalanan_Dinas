<?php

namespace App\Support;

class SpmFormConfig
{
    /**
     * Pilihan mode surat.
     *
     * @var array<string, string>
     */
    public const JENIS_SURAT_OPTIONS = [
        'surat_1' => 'Surat 1 (Perjalanan Dinas / Honorarium)',
        'surat_2' => 'Surat 2 (Belanja Barang & Jasa)',
        'keduanya' => 'Keduanya (Surat 1 & Surat 2)',
    ];

    /**
     * Label ringkas mode surat untuk badge tabel riwayat.
     *
     * @var array<string, string>
     */
    public const JENIS_SURAT_SHORT_LABELS = [
        'surat_1' => 'Surat 1',
        'surat_2' => 'Surat 2',
        'keduanya' => 'Keduanya',
    ];

    /**
     * Pilihan ukuran kertas default dokumen.
     *
     * @var array<string, string>
     */
    public const UKURAN_KERTAS_OPTIONS = [
        'A4' => 'A4 (210 mm x 297 mm)',
        'F4' => 'F4 / Folio (215 mm x 330 mm)',
    ];

    /**
     * Pilihan status ceklis.
     *
     * @var array<string, string>
     */
    public const CEKLIS_OPTIONS = [
        'A' => 'Ada',
        'TA' => 'Tidak Ada',
        'TP' => 'Tidak Perlu',
    ];

    /**
     * 3 kategori blok kiri atas Surat 1 (persis sesuai Bagian 6 SPEC.md).
     *
     * @var list<string>
     */
    public const SURAT_1_KATEGORI = [
        'BELANJA BARANG DAN JASA',
        'PERJALANAN DINAS',
        'HONORARIUM',
    ];

    /**
     * 18 item ceklis resmi Surat 1 (persis sesuai Bagian 6 SPEC.md).
     *
     * @var array<int, string>
     */
    public const SURAT_1_ITEMS = [
        1 => 'Pengantar SP2D',
        2 => 'SPP Lengkap',
        3 => 'SPT-JM',
        4 => 'SPT-JB',
        5 => 'Daftar Nominatif Perjalanan Dinas / Honorarium',
        6 => 'SPPD Lengkap',
        7 => 'Surat Tugas',
        8 => 'Bukti - bukti Perjalanan Dinas',
        9 => 'Dokumentasi',
        10 => 'Laporan Perjalanan Dinas',
        11 => 'Kwitansi',
        12 => 'Taksasi (Rincian Biaya Perjalanan Dinas)',
        13 => 'SK Kadis',
        14 => 'Notulen Rapat',
        15 => 'E - Billing',
        16 => 'DPA',
        17 => 'SPD',
        18 => 'Surat Pernyataan SPM LS',
    ];

    /**
     * 24 item ceklis tetap resmi Surat 2 (persis sesuai Bagian 6 SPEC.md).
     *
     * @var array<int, string>
     */
    public const SURAT_2_ITEMS = [
        1 => 'Pengantar SP2D',
        2 => 'Permohonan Rekanan',
        3 => 'Disposisi Atas Surat Permohonan Rekanan Dari KPA',
        4 => 'Ringkasan Kontrak',
        5 => 'SPT - JM (Pernyataan Mutlak)',
        6 => 'Rincian Pajak',
        7 => 'SPT - JB (Pernyataan Belanja)',
        8 => 'Faktur / E-Billing Pajak',
        9 => 'NPWP Rekanan / Dinas',
        10 => 'Pernyataan Rekening',
        11 => 'Referensi Bank',
        12 => 'BA Pembayaran',
        13 => 'Kwitansi Rekanan & Dinas',
        14 => 'Rincian U M K',
        15 => 'Surat Pernyataan U M K',
        16 => 'BA Fisik / Buku Laporan',
        17 => 'BPJS Ketenaga Kerjaan',
        18 => 'Kontrak',
        19 => 'Pernyataan SPM-LS Pihak Ketiga',
        20 => 'Pernyataan Kelengkapan Adm Oleh PPK',
        21 => 'Foto Pek / Daftar Hadir',
        22 => 'BAST (PHO / FHO / Buku Laporan)',
        23 => 'SPP',
        24 => 'Fotocopy SP2D Pembayaran Sebelumnya',
    ];

    /**
     * Nomor baris tambahan opsional pada Surat 2.
     *
     * @var list<int>
     */
    public const SURAT_2_OPTIONAL_ITEM_NUMBERS = [25, 26];

    /**
     * Daftar 3 pejabat pemeriksa Surat 1 (persis sesuai Bagian 6 SPEC.md).
     *
     * @var array<string, string>
     */
    public const SURAT_1_PEJABAT = [
        'kasubbag' => 'Kepala Sub Bagian Keuangan Dinas Perumahan dan Kawasan Permukiman Prov. Sumsel',
        'sekretaris' => 'Sekretaris Dinas Perumahan dan Kawasan Permukiman Prov. Sumsel',
        'pa_kpa' => 'Pengguna Anggaran / Kuasa Pengguna Anggaran Dinas Perumahan dan Kawasan Permukiman Prov. Sumsel',
    ];

    /**
     * Daftar 3 pejabat pemeriksa Surat 2 (persis sesuai Bagian 6 SPEC.md).
     *
     * @var array<string, string>
     */
    public const SURAT_2_PEJABAT = [
        'kasubbag' => 'Ka Sub Bag Keu',
        'sekretaris' => 'Sekretaris',
        'pa_kpa' => 'PA / KPA',
    ];

    /**
     * Keterangan dan catatan kaki resmi Surat 2 (persis sesuai Bagian 6 SPEC.md).
     *
     * @var array{keterangan: string, catatan: array<string, string>, bpjs_note: string}
     */
    public const SURAT_2_FOOTER_NOTES = [
        'keterangan' => 'Proposal dilampirkan pada saat Pembayaran UMK / Pembayaran Pertama jika tidak ada UMK',
        'catatan' => [
            'A' => 'Ada',
            'TA' => 'Tidak Ada',
            'TP' => 'Tidak Perlu',
        ],
        'bpjs_note' => 'BPJS Ketenaga Kerjaan Dilampirkan Saat Permintaan UMK / Awal Pembayaran',
    ];

    /**
     * Struktur bawaan JSON data_surat_1.
     *
     * @return array<string, mixed>
     */
    public static function defaultDataSurat1(): array
    {
        $ceklis = [];

        foreach (array_keys(self::SURAT_1_ITEMS) as $number) {
            $ceklis[$number] = '';
        }

        return [
            'kategori' => [],
            'ceklis' => $ceklis,
            'kotak_status' => [
                'cetak_spp_spm' => '',
                'perbaikan' => '',
                'paraf' => '',
            ],
            'keuangan' => [
                'kode_nama_kegiatan' => '',
                'pagu' => 0,
                'spm_sebelumnya' => 0,
                'spm_sekarang' => 0,
                'jumlah' => 0,
                'sisa' => 0,
            ],
            'uraian_pejabat' => [
                'kasubbag' => '',
                'sekretaris' => '',
                'pa_kpa' => '',
            ],
        ];
    }

    /**
     * Struktur bawaan JSON data_surat_2.
     *
     * @return array<string, mixed>
     */
    public static function defaultDataSurat2(): array
    {
        $ceklis = [];

        foreach (array_keys(self::SURAT_2_ITEMS) as $number) {
            $ceklis[$number] = '';
        }

        $itemTambahan = [];

        foreach (self::SURAT_2_OPTIONAL_ITEM_NUMBERS as $number) {
            $ceklis[$number] = '';
            $itemTambahan[$number] = '';
        }

        return [
            'ceklis' => $ceklis,
            'item_tambahan' => $itemTambahan,
            'kotak_status' => [
                'spp_spm' => '',
                'perbaikan' => '',
                'paraf' => '',
            ],
            'keuangan' => [
                'nama_kegiatan' => '',
                'pagu' => 0,
                'spm_sebelumnya' => 0,
                'spm_sekarang' => 0,
                'jumlah' => 0,
                'sisa' => 0,
            ],
            'uraian_pejabat' => [
                'kasubbag' => '',
                'sekretaris' => '',
                'pa_kpa' => '',
            ],
        ];
    }

    /**
     * Normalisasi dan hitung ulang field keuangan untuk data_surat_1.
     *
     * @param  array<string, mixed>|null  $raw
     * @return array<string, mixed>
     */
    public static function normalizeDataSurat1(?array $raw): array
    {
        $raw ??= [];
        $validCeklisValues = array_keys(self::CEKLIS_OPTIONS);

        $rawKategori = is_array($raw['kategori'] ?? null) ? $raw['kategori'] : [];
        $kategori = array_values(array_intersect(self::SURAT_1_KATEGORI, $rawKategori));

        $rawCeklis = is_array($raw['ceklis'] ?? null) ? $raw['ceklis'] : [];
        $ceklis = [];

        foreach (array_keys(self::SURAT_1_ITEMS) as $number) {
            $val = (string) ($rawCeklis[$number] ?? $rawCeklis[(string) $number] ?? '');
            $ceklis[$number] = in_array($val, $validCeklisValues, true) ? $val : '';
        }

        $rawStatus = is_array($raw['kotak_status'] ?? null) ? $raw['kotak_status'] : [];
        $rawKeuangan = is_array($raw['keuangan'] ?? null) ? $raw['keuangan'] : [];
        $rawPejabat = is_array($raw['uraian_pejabat'] ?? null) ? $raw['uraian_pejabat'] : [];

        $pagu = self::toNumber($rawKeuangan['pagu'] ?? 0);
        $spmSebelumnya = self::toNumber($rawKeuangan['spm_sebelumnya'] ?? 0);
        $spmSekarang = self::toNumber($rawKeuangan['spm_sekarang'] ?? 0);
        $jumlah = self::toNumber($spmSebelumnya + $spmSekarang);
        $sisa = self::toNumber($pagu - $jumlah);

        return [
            'kategori' => $kategori,
            'ceklis' => $ceklis,
            'kotak_status' => [
                'cetak_spp_spm' => trim((string) ($rawStatus['cetak_spp_spm'] ?? '')),
                'perbaikan' => trim((string) ($rawStatus['perbaikan'] ?? '')),
                'paraf' => trim((string) ($rawStatus['paraf'] ?? '')),
            ],
            'keuangan' => [
                'kode_nama_kegiatan' => trim((string) ($rawKeuangan['kode_nama_kegiatan'] ?? '')),
                'pagu' => $pagu,
                'spm_sebelumnya' => $spmSebelumnya,
                'spm_sekarang' => $spmSekarang,
                'jumlah' => $jumlah,
                'sisa' => $sisa,
            ],
            'uraian_pejabat' => [
                'kasubbag' => trim((string) ($rawPejabat['kasubbag'] ?? '')),
                'sekretaris' => trim((string) ($rawPejabat['sekretaris'] ?? '')),
                'pa_kpa' => trim((string) ($rawPejabat['pa_kpa'] ?? '')),
            ],
        ];
    }

    /**
     * Normalisasi dan hitung ulang field keuangan untuk data_surat_2.
     *
     * @param  array<string, mixed>|null  $raw
     * @return array<string, mixed>
     */
    public static function normalizeDataSurat2(?array $raw): array
    {
        $raw ??= [];
        $validCeklisValues = array_keys(self::CEKLIS_OPTIONS);

        $rawCeklis = is_array($raw['ceklis'] ?? null) ? $raw['ceklis'] : [];
        $ceklis = [];

        $allNumbers = array_merge(array_keys(self::SURAT_2_ITEMS), self::SURAT_2_OPTIONAL_ITEM_NUMBERS);

        foreach ($allNumbers as $number) {
            $val = (string) ($rawCeklis[$number] ?? $rawCeklis[(string) $number] ?? '');
            $ceklis[$number] = in_array($val, $validCeklisValues, true) ? $val : '';
        }

        $rawItemTambahan = is_array($raw['item_tambahan'] ?? null) ? $raw['item_tambahan'] : [];
        $itemTambahan = [];

        foreach (self::SURAT_2_OPTIONAL_ITEM_NUMBERS as $number) {
            $itemTambahan[$number] = trim((string) ($rawItemTambahan[$number] ?? $rawItemTambahan[(string) $number] ?? ''));
        }

        $rawStatus = is_array($raw['kotak_status'] ?? null) ? $raw['kotak_status'] : [];
        $rawKeuangan = is_array($raw['keuangan'] ?? null) ? $raw['keuangan'] : [];
        $rawPejabat = is_array($raw['uraian_pejabat'] ?? null) ? $raw['uraian_pejabat'] : [];

        $pagu = self::toNumber($rawKeuangan['pagu'] ?? 0);
        $spmSebelumnya = self::toNumber($rawKeuangan['spm_sebelumnya'] ?? 0);
        $spmSekarang = self::toNumber($rawKeuangan['spm_sekarang'] ?? 0);
        $jumlah = self::toNumber($spmSebelumnya + $spmSekarang);
        $sisa = self::toNumber($pagu - $jumlah);

        return [
            'ceklis' => $ceklis,
            'item_tambahan' => $itemTambahan,
            'kotak_status' => [
                'spp_spm' => trim((string) ($rawStatus['spp_spm'] ?? '')),
                'perbaikan' => trim((string) ($rawStatus['perbaikan'] ?? '')),
                'paraf' => trim((string) ($rawStatus['paraf'] ?? '')),
            ],
            'keuangan' => [
                'nama_kegiatan' => trim((string) ($rawKeuangan['nama_kegiatan'] ?? '')),
                'pagu' => $pagu,
                'spm_sebelumnya' => $spmSebelumnya,
                'spm_sekarang' => $spmSekarang,
                'jumlah' => $jumlah,
                'sisa' => $sisa,
            ],
            'uraian_pejabat' => [
                'kasubbag' => trim((string) ($rawPejabat['kasubbag'] ?? '')),
                'sekretaris' => trim((string) ($rawPejabat['sekretaris'] ?? '')),
                'pa_kpa' => trim((string) ($rawPejabat['pa_kpa'] ?? '')),
            ],
        ];
    }

    /**
     * Format angka menjadi string Rupiah (ribuan dengan titik).
     */
    public static function formatRupiah(int|float $amount): string
    {
        $sign = $amount < 0 ? '-' : '';
        $abs = abs((float) $amount);
        $decimals = fmod($abs, 1.0) === 0.0 ? 0 : 2;

        return $sign.'Rp '.number_format($abs, $decimals, ',', '.');
    }

    /**
     * Konversi input angka menjadi int atau float bersih.
     */
    private static function toNumber(mixed $value): int|float
    {
        if ($value === null || $value === '') {
            return 0;
        }

        $number = is_numeric($value) ? (float) $value : 0.0;

        return fmod($number, 1.0) === 0.0 ? (int) $number : round($number, 2);
    }
}
