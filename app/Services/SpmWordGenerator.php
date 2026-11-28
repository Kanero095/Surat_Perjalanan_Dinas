<?php

namespace App\Services;

use App\Models\SpmDocument;
use App\Support\SpmFormConfig;
use InvalidArgumentException;
use PhpOffice\PhpWord\Element\Cell;
use PhpOffice\PhpWord\Element\Section;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Settings;
use PhpOffice\PhpWord\Shared\Converter;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\SimpleType\TblWidth;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SpmWordGenerator
{
    public const DOCX_MIME = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';

    /**
     * Build a programmatic PhpWord instance for the given SPM document and paper size.
     */
    public function make(SpmDocument $document, string $paper): PhpWord
    {
        $normalizedPaper = strtoupper($paper);

        if (! array_key_exists($normalizedPaper, SpmFormConfig::UKURAN_KERTAS_OPTIONS)) {
            throw new InvalidArgumentException("Ukuran kertas tidak didukung: {$paper}");
        }

        Settings::setOutputEscapingEnabled(true);

        $phpWord = new PhpWord;
        $phpWord->setDefaultFontName('Arial');
        $phpWord->setDefaultFontSize($normalizedPaper === 'F4' ? 8.5 : 8);
        $phpWord->setDefaultParagraphStyle([
            'spaceBefore' => 0,
            'spaceAfter' => 0,
            'lineHeight' => 1.05,
        ]);

        $sectionStyle = $this->sectionStyle($normalizedPaper);
        $contentWidth = (int) ($sectionStyle['pageSizeW'] - $sectionStyle['marginLeft'] - $sectionStyle['marginRight']);

        if (in_array($document->jenis_surat, ['surat_1', 'keduanya'], true)) {
            $dataSurat1 = SpmFormConfig::normalizeDataSurat1($document->data_surat_1);
            $section1 = $phpWord->addSection($sectionStyle);
            $this->buildSurat1($section1, $dataSurat1, $normalizedPaper, $contentWidth);
        }

        if (in_array($document->jenis_surat, ['surat_2', 'keduanya'], true)) {
            $dataSurat2 = SpmFormConfig::normalizeDataSurat2($document->data_surat_2);
            $section2 = $phpWord->addSection($sectionStyle);
            $this->buildSurat2($section2, $dataSurat2, $normalizedPaper, $contentWidth);
        }

        return $phpWord;
    }

    /**
     * Stream the generated Word (.docx) file on-the-fly without persisting anything in storage/app.
     */
    public function download(SpmDocument $document, string $paper): StreamedResponse
    {
        $normalizedPaper = strtoupper($paper);
        $phpWord = $this->make($document, $normalizedPaper);
        $filename = $this->filename($document, $normalizedPaper);

        return response()->streamDownload(function () use ($phpWord): void {
            $tempFile = tempnam(sys_get_temp_dir(), 'spm_docx_');

            if ($tempFile === false) {
                throw new RuntimeException('Gagal membuat berkas sementara untuk ekspor Word.');
            }

            try {
                $writer = IOFactory::createWriter($phpWord, 'Word2007');
                $writer->save($tempFile);

                readfile($tempFile);
            } finally {
                if (is_file($tempFile)) {
                    @unlink($tempFile);
                }
            }
        }, $filename, [
            'Content-Type' => self::DOCX_MIME,
        ]);
    }

    /**
     * Generate a clean, descriptive Word filename.
     */
    public function filename(SpmDocument $document, string $paper): string
    {
        return sprintf('Ceklis-SPM-%d-%s.docx', $document->id, strtoupper($paper));
    }

    /**
     * Build page dimensions and margins in twips for A4 or F4.
     *
     * @return array<string, float|int|string>
     */
    private function sectionStyle(string $paper): array
    {
        if ($paper === 'F4') {
            return [
                'orientation' => 'portrait',
                'pageSizeW' => Converter::cmToTwip(21.5),
                'pageSizeH' => Converter::cmToTwip(33.0),
                'marginTop' => Converter::cmToTwip(0.9),
                'marginBottom' => Converter::cmToTwip(0.9),
                'marginLeft' => Converter::cmToTwip(1.1),
                'marginRight' => Converter::cmToTwip(1.1),
            ];
        }

        return [
            'orientation' => 'portrait',
            'pageSizeW' => Converter::cmToTwip(21.0),
            'pageSizeH' => Converter::cmToTwip(29.7),
            'marginTop' => Converter::cmToTwip(0.7),
            'marginBottom' => Converter::cmToTwip(0.7),
            'marginLeft' => Converter::cmToTwip(1.0),
            'marginRight' => Converter::cmToTwip(1.0),
        ];
    }

    /**
     * Build Dokumen 1: Surat 1 (Perjalanan Dinas, Honorarium).
     *
     * @param  array<string, mixed>  $data
     */
    private function buildSurat1(Section $section, array $data, string $paper, int $contentWidth): void
    {
        $isF4 = $paper === 'F4';
        $titleSize = $isF4 ? 10.5 : 9.5;
        $bodySize = $isF4 ? 8.5 : 8.0;
        $tableSize = $isF4 ? 8.0 : 7.5;
        $smallGap = $isF4 ? 90 : 60;

        // 1. Header Rata Tengah Tebal
        $section->addText(
            'CEKLIS PENERBITAN SURAT PERINTAH MEMBAYAR (SPM)',
            ['bold' => true, 'size' => $titleSize],
            ['alignment' => Jc::CENTER, 'spaceAfter' => 20]
        );
        $section->addText(
            'PERJALANAN DINAS, HONORARIUM',
            ['bold' => true, 'size' => $titleSize],
            ['alignment' => Jc::CENTER, 'spaceAfter' => $smallGap]
        );

        // 2. Blok Kategori (3 Kotak Kiri Atas)
        $kategoriTerpilih = is_array($data['kategori'] ?? null) ? $data['kategori'] : [];
        $katTable = $section->addTable([
            'borderSize' => 0,
            'borderColor' => 'FFFFFF',
            'cellMarginTop' => 20,
            'cellMarginBottom' => 20,
            'cellMarginLeft' => 40,
            'cellMarginRight' => 40,
        ]);

        foreach (SpmFormConfig::SURAT_1_KATEGORI as $kategori) {
            $isChecked = in_array($kategori, $kategoriTerpilih, true);
            $katTable->addRow($isF4 ? 240 : 210);

            $boxCell = $katTable->addCell(280, [
                'borderSize' => 6,
                'borderColor' => '000000',
                'valign' => 'center',
            ]);
            $boxCell->addText(
                $isChecked ? "\u{2713}" : ' ',
                ['name' => 'DejaVu Sans', 'bold' => true, 'size' => $bodySize],
                ['alignment' => Jc::CENTER]
            );

            $labelCell = $katTable->addCell(4200, [
                'borderSize' => 0,
                'borderColor' => 'FFFFFF',
                'valign' => 'center',
            ]);
            $labelCell->addText(
                $kategori,
                ['bold' => true, 'size' => $bodySize],
                ['spaceBefore' => 0, 'spaceAfter' => 0]
            );
        }

        $section->addText('', ['size' => 2], ['spaceAfter' => $smallGap]);

        // 3. Daftar Ceklis 18 Poin (Borderless agar sejajar rapi)
        $ceklis = is_array($data['ceklis'] ?? null) ? $data['ceklis'] : [];
        $colNo = (int) round($contentWidth * 0.05);
        $colLabel = (int) round($contentWidth * 0.67);
        $colNoRight = (int) round($contentWidth * 0.05);
        $colOpts = $contentWidth - $colNo - $colLabel - $colNoRight;

        $ceklisTable = $section->addTable([
            'width' => $contentWidth,
            'unit' => TblWidth::TWIP,
            'borderSize' => 0,
            'borderColor' => 'FFFFFF',
            'cellMarginTop' => $isF4 ? 32 : 18,
            'cellMarginBottom' => $isF4 ? 32 : 18,
            'cellMarginLeft' => 40,
            'cellMarginRight' => 40,
        ]);

        foreach (SpmFormConfig::SURAT_1_ITEMS as $no => $label) {
            $selected = (string) ($ceklis[$no] ?? $ceklis[(string) $no] ?? '');
            $ceklisTable->addRow($isF4 ? 260 : 215);

            $ceklisTable->addCell($colNo, ['valign' => 'center'])->addText(
                "{$no}.",
                ['size' => $bodySize],
                ['alignment' => Jc::RIGHT]
            );

            $ceklisTable->addCell($colLabel, ['valign' => 'center'])->addText(
                $label,
                ['size' => $bodySize]
            );

            $ceklisTable->addCell($colNoRight, ['valign' => 'center'])->addText(
                "{$no}.",
                ['size' => $bodySize],
                ['alignment' => Jc::RIGHT]
            );

            $optRun = $ceklisTable->addCell($colOpts, ['valign' => 'center'])->addTextRun(['alignment' => Jc::LEFT]);
            $options = array_keys(SpmFormConfig::CEKLIS_OPTIONS);

            foreach ($options as $index => $opt) {
                if ($selected === $opt) {
                    $optRun->addText("[ {$opt} ]", [
                        'bold' => true,
                        'size' => $bodySize,
                        'shading' => ['fill' => 'E5E7EB'],
                    ]);
                } else {
                    $optRun->addText($opt, ['size' => $bodySize]);
                }

                if ($index < count($options) - 1) {
                    $optRun->addText(' / ', ['size' => $bodySize]);
                }
            }
        }

        $section->addText('', ['size' => 2], ['spaceAfter' => $smallGap]);

        // 4. 3 Kotak Status Kecil Rata Kanan
        $kotakStatus = is_array($data['kotak_status'] ?? null) ? $data['kotak_status'] : [];
        $this->addStatusBoxes(
            $section,
            [
                'Cetak SPP/SPM' => (string) ($kotakStatus['cetak_spp_spm'] ?? ''),
                'Perbaikan' => (string) ($kotakStatus['perbaikan'] ?? ''),
                'Paraf' => (string) ($kotakStatus['paraf'] ?? ''),
            ],
            $contentWidth,
            $tableSize,
            $isF4 ? 420 : 320
        );

        $section->addText('', ['size' => 2], ['spaceAfter' => $smallGap]);

        // 5. Tabel Keuangan Surat 1
        $keuangan = is_array($data['keuangan'] ?? null) ? $data['keuangan'] : [];
        $wKegiatan = (int) round($contentWidth * 0.28);
        $wPagu = (int) round($contentWidth * 0.15);
        $wSub = (int) round($contentWidth * 0.14);
        $wSisa = $contentWidth - $wKegiatan - $wPagu - ($wSub * 3);

        $finTable = $section->addTable($this->borderedTableStyle($contentWidth, $isF4 ? 50 : 35));
        $headerCellStyle = ['bgColor' => 'F3F4F6', 'valign' => 'center'];

        // Row 1 Header
        $finTable->addRow();
        $finTable->addCell($wKegiatan, array_merge($headerCellStyle, ['vMerge' => 'restart']))
            ->addText('Kode Kegiatan / Nama Pekerjaan', ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::CENTER]);
        $finTable->addCell($wPagu, array_merge($headerCellStyle, ['vMerge' => 'restart']))
            ->addText('Pagu Rekening Belanja / Kontrak', ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::CENTER]);
        $finTable->addCell($wSub * 3, array_merge($headerCellStyle, ['gridSpan' => 3]))
            ->addText('SPM (Rp)', ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::CENTER]);
        $finTable->addCell($wSisa, array_merge($headerCellStyle, ['vMerge' => 'restart']))
            ->addText('Sisa Dana (Rp)', ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::CENTER]);

        // Row 2 Sub-Header
        $finTable->addRow();
        $finTable->addCell($wKegiatan, array_merge($headerCellStyle, ['vMerge' => 'continue']));
        $finTable->addCell($wPagu, array_merge($headerCellStyle, ['vMerge' => 'continue']));
        $finTable->addCell($wSub, $headerCellStyle)
            ->addText('Sebelumnya', ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::CENTER]);
        $finTable->addCell($wSub, $headerCellStyle)
            ->addText('Sekarang', ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::CENTER]);
        $finTable->addCell($wSub, $headerCellStyle)
            ->addText('Jumlah', ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::CENTER]);
        $finTable->addCell($wSisa, array_merge($headerCellStyle, ['vMerge' => 'continue']));

        // Row 3 Data
        $finTable->addRow($isF4 ? 540 : 420);
        $finTable->addCell($wKegiatan, ['valign' => 'top'])
            ->addText((string) ($keuangan['kode_nama_kegiatan'] ?? ''), ['size' => $tableSize]);
        $finTable->addCell($wPagu, ['valign' => 'top'])
            ->addText(SpmFormConfig::formatRupiah($keuangan['pagu'] ?? 0), ['size' => $tableSize], ['alignment' => Jc::RIGHT]);
        $finTable->addCell($wSub, ['valign' => 'top'])
            ->addText(SpmFormConfig::formatRupiah($keuangan['spm_sebelumnya'] ?? 0), ['size' => $tableSize], ['alignment' => Jc::RIGHT]);
        $finTable->addCell($wSub, ['valign' => 'top'])
            ->addText(SpmFormConfig::formatRupiah($keuangan['spm_sekarang'] ?? 0), ['size' => $tableSize], ['alignment' => Jc::RIGHT]);
        $finTable->addCell($wSub, ['valign' => 'top'])
            ->addText(SpmFormConfig::formatRupiah($keuangan['jumlah'] ?? 0), ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::RIGHT]);
        $finTable->addCell($wSisa, ['valign' => 'top'])
            ->addText(SpmFormConfig::formatRupiah($keuangan['sisa'] ?? 0), ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::RIGHT]);

        $section->addText('', ['size' => 2], ['spaceAfter' => $smallGap]);

        // 6. Tabel Pejabat Pemeriksa Surat 1
        $uraianPejabat = is_array($data['uraian_pejabat'] ?? null) ? $data['uraian_pejabat'] : [];
        $wNo = (int) round($contentWidth * 0.05);
        $wPejabat = (int) round($contentWidth * 0.42);
        $wUraian = (int) round($contentWidth * 0.33);
        $wTtd = $contentWidth - $wNo - $wPejabat - $wUraian;

        $pejabatTable = $section->addTable($this->borderedTableStyle($contentWidth, $isF4 ? 55 : 40));
        $pejabatTable->addRow();
        $pejabatTable->addCell($wNo, $headerCellStyle)->addText('No', ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::CENTER]);
        $pejabatTable->addCell($wPejabat, $headerCellStyle)->addText('PEJABAT YANG MEMERIKSA', ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::CENTER]);
        $pejabatTable->addCell($wUraian, $headerCellStyle)->addText('URAIAN', ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::CENTER]);
        $pejabatTable->addCell($wTtd, $headerCellStyle)->addText('TANDA TANGAN', ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::CENTER]);

        $index = 1;
        foreach (SpmFormConfig::SURAT_1_PEJABAT as $key => $jabatan) {
            $pejabatTable->addRow($isF4 ? 950 : 720);
            $pejabatTable->addCell($wNo, ['valign' => 'top'])->addText((string) $index, ['size' => $tableSize], ['alignment' => Jc::CENTER]);
            $pejabatTable->addCell($wPejabat, ['valign' => 'top'])->addText($jabatan, ['size' => $tableSize]);

            $uraianCell = $pejabatTable->addCell($wUraian, ['valign' => 'top']);
            $this->addMultilineText($uraianCell, (string) ($uraianPejabat[$key] ?? ''), ['size' => $tableSize]);

            $pejabatTable->addCell($wTtd, ['valign' => 'top'])->addText(' ', ['size' => $tableSize]);
            $index++;
        }
    }

    /**
     * Build Dokumen 2: Surat 2 (Belanja Barang dan Jasa).
     *
     * @param  array<string, mixed>  $data
     */
    private function buildSurat2(Section $section, array $data, string $paper, int $contentWidth): void
    {
        $isF4 = $paper === 'F4';
        $titleSize = $isF4 ? 10.5 : 9.5;
        $bodySize = $isF4 ? 8.0 : 7.2;
        $tableSize = $isF4 ? 7.6 : 6.9;
        $footerSize = $isF4 ? 7.5 : 6.8;
        $smallGap = $isF4 ? 70 : 40;

        // 1. Header Rata Tengah Tebal
        $section->addText(
            'CEKLIS PENERBITAN SPM',
            ['bold' => true, 'size' => $titleSize],
            ['alignment' => Jc::CENTER, 'spaceAfter' => $smallGap]
        );

        // 2. Daftar Ceklis 26 Baris (1-24 tetap, 25-26 opsional)
        $ceklis = is_array($data['ceklis'] ?? null) ? $data['ceklis'] : [];
        $itemTambahan = is_array($data['item_tambahan'] ?? null) ? $data['item_tambahan'] : [];

        $colNo = (int) round($contentWidth * 0.05);
        $colLabel = (int) round($contentWidth * 0.69);
        $colNoRight = (int) round($contentWidth * 0.05);
        $colBox = (int) round($contentWidth * 0.07);
        $colBoxLast = $contentWidth - $colNo - $colLabel - $colNoRight - ($colBox * 2);

        $noBorderCell = [
            'borderTopSize' => 0,
            'borderBottomSize' => 0,
            'borderLeftSize' => 0,
            'borderRightSize' => 0,
            'borderTopColor' => 'FFFFFF',
            'borderBottomColor' => 'FFFFFF',
            'borderLeftColor' => 'FFFFFF',
            'borderRightColor' => 'FFFFFF',
            'valign' => 'center',
        ];

        $boxHeaderCell = [
            'borderSize' => 6,
            'borderColor' => '000000',
            'bgColor' => 'F3F4F6',
            'valign' => 'center',
        ];

        $boxDataCell = [
            'borderSize' => 6,
            'borderColor' => '000000',
            'valign' => 'center',
        ];

        $ceklisTable = $section->addTable([
            'width' => $contentWidth,
            'unit' => TblWidth::TWIP,
            'borderSize' => 0,
            'borderColor' => 'FFFFFF',
            'cellMarginTop' => $isF4 ? 22 : 12,
            'cellMarginBottom' => $isF4 ? 22 : 12,
            'cellMarginLeft' => 35,
            'cellMarginRight' => 35,
        ]);

        // Header Row (A | TA | TP)
        $ceklisTable->addRow($isF4 ? 230 : 190);
        $ceklisTable->addCell($colNo + $colLabel + $colNoRight, array_merge($noBorderCell, ['gridSpan' => 3]));
        $ceklisTable->addCell($colBox, $boxHeaderCell)->addText('A', ['bold' => true, 'size' => $bodySize], ['alignment' => Jc::CENTER]);
        $ceklisTable->addCell($colBox, $boxHeaderCell)->addText('TA', ['bold' => true, 'size' => $bodySize], ['alignment' => Jc::CENTER]);
        $ceklisTable->addCell($colBoxLast, $boxHeaderCell)->addText('TP', ['bold' => true, 'size' => $bodySize], ['alignment' => Jc::CENTER]);

        $allItems = SpmFormConfig::SURAT_2_ITEMS;
        foreach (SpmFormConfig::SURAT_2_OPTIONAL_ITEM_NUMBERS as $optNo) {
            $allItems[$optNo] = trim((string) ($itemTambahan[$optNo] ?? $itemTambahan[(string) $optNo] ?? ''));
        }

        foreach ($allItems as $no => $label) {
            $selected = (string) ($ceklis[$no] ?? $ceklis[(string) $no] ?? '');
            $ceklisTable->addRow($isF4 ? 225 : 185);

            $ceklisTable->addCell($colNo, $noBorderCell)->addText("{$no}.", ['size' => $bodySize], ['alignment' => Jc::RIGHT]);
            $ceklisTable->addCell($colLabel, $noBorderCell)->addText($label !== '' ? $label : ' ', ['size' => $bodySize]);
            $ceklisTable->addCell($colNoRight, $noBorderCell)->addText("{$no}.", ['size' => $bodySize], ['alignment' => Jc::RIGHT]);

            $ceklisTable->addCell($colBox, $boxDataCell)->addText(
                $selected === 'A' ? "\u{2713}" : ' ',
                ['name' => 'DejaVu Sans', 'bold' => true, 'size' => $bodySize],
                ['alignment' => Jc::CENTER]
            );
            $ceklisTable->addCell($colBox, $boxDataCell)->addText(
                $selected === 'TA' ? "\u{2713}" : ' ',
                ['name' => 'DejaVu Sans', 'bold' => true, 'size' => $bodySize],
                ['alignment' => Jc::CENTER]
            );
            $ceklisTable->addCell($colBoxLast, $boxDataCell)->addText(
                $selected === 'TP' ? "\u{2713}" : ' ',
                ['name' => 'DejaVu Sans', 'bold' => true, 'size' => $bodySize],
                ['alignment' => Jc::CENTER]
            );
        }

        $section->addText('', ['size' => 2], ['spaceAfter' => $smallGap]);

        // 3. 3 Kotak Status Kecil
        $kotakStatus = is_array($data['kotak_status'] ?? null) ? $data['kotak_status'] : [];
        $this->addStatusBoxes(
            $section,
            [
                'SPP/SPM' => (string) ($kotakStatus['spp_spm'] ?? ''),
                'Perbaikan' => (string) ($kotakStatus['perbaikan'] ?? ''),
                'Paraf' => (string) ($kotakStatus['paraf'] ?? ''),
            ],
            $contentWidth,
            $tableSize,
            $isF4 ? 340 : 250
        );

        $section->addText('', ['size' => 2], ['spaceAfter' => $smallGap]);

        // 4. Tabel Keuangan Surat 2 (colspan 4 untuk SPM (Rp.))
        $keuangan = is_array($data['keuangan'] ?? null) ? $data['keuangan'] : [];
        $wKegiatan = (int) round($contentWidth * 0.28);
        $wPagu = (int) round($contentWidth * 0.16);
        $wSub = (int) round($contentWidth * 0.14);
        $wSisa = $contentWidth - $wKegiatan - $wPagu - ($wSub * 3);

        $finTable = $section->addTable($this->borderedTableStyle($contentWidth, $isF4 ? 40 : 28));
        $headerCellStyle = ['bgColor' => 'F3F4F6', 'valign' => 'center'];

        // Row 1 Header
        $finTable->addRow();
        $finTable->addCell($wKegiatan, array_merge($headerCellStyle, ['vMerge' => 'restart']))
            ->addText('Nama Kegiatan / Pekerjaan', ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::CENTER]);
        $finTable->addCell($wPagu, array_merge($headerCellStyle, ['vMerge' => 'restart']))
            ->addText('Pagu Agg / Kontrak', ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::CENTER]);
        $finTable->addCell(($wSub * 3) + $wSisa, array_merge($headerCellStyle, ['gridSpan' => 4]))
            ->addText('SPM (Rp.)', ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::CENTER]);

        // Row 2 Sub-Header
        $finTable->addRow();
        $finTable->addCell($wKegiatan, array_merge($headerCellStyle, ['vMerge' => 'continue']));
        $finTable->addCell($wPagu, array_merge($headerCellStyle, ['vMerge' => 'continue']));
        $finTable->addCell($wSub, $headerCellStyle)->addText('Sebelumnya', ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::CENTER]);
        $finTable->addCell($wSub, $headerCellStyle)->addText('Sekarang', ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::CENTER]);
        $finTable->addCell($wSub, $headerCellStyle)->addText('Jumlah', ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::CENTER]);
        $finTable->addCell($wSisa, $headerCellStyle)->addText('Sisa', ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::CENTER]);

        // Row 3 Data
        $finTable->addRow($isF4 ? 450 : 340);
        $finTable->addCell($wKegiatan, ['valign' => 'top'])
            ->addText((string) ($keuangan['nama_kegiatan'] ?? ''), ['size' => $tableSize]);
        $finTable->addCell($wPagu, ['valign' => 'top'])
            ->addText(SpmFormConfig::formatRupiah($keuangan['pagu'] ?? 0), ['size' => $tableSize], ['alignment' => Jc::RIGHT]);
        $finTable->addCell($wSub, ['valign' => 'top'])
            ->addText(SpmFormConfig::formatRupiah($keuangan['spm_sebelumnya'] ?? 0), ['size' => $tableSize], ['alignment' => Jc::RIGHT]);
        $finTable->addCell($wSub, ['valign' => 'top'])
            ->addText(SpmFormConfig::formatRupiah($keuangan['spm_sekarang'] ?? 0), ['size' => $tableSize], ['alignment' => Jc::RIGHT]);
        $finTable->addCell($wSub, ['valign' => 'top'])
            ->addText(SpmFormConfig::formatRupiah($keuangan['jumlah'] ?? 0), ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::RIGHT]);
        $finTable->addCell($wSisa, ['valign' => 'top'])
            ->addText(SpmFormConfig::formatRupiah($keuangan['sisa'] ?? 0), ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::RIGHT]);

        $section->addText('', ['size' => 2], ['spaceAfter' => $smallGap]);

        // 5. Tabel Pejabat Pemeriksa Surat 2 (Tanpa Kolom No)
        $uraianPejabat = is_array($data['uraian_pejabat'] ?? null) ? $data['uraian_pejabat'] : [];
        $wPejabat = (int) round($contentWidth * 0.22);
        $wUraian = (int) round($contentWidth * 0.55);
        $wTtd = $contentWidth - $wPejabat - $wUraian;

        $pejabatTable = $section->addTable($this->borderedTableStyle($contentWidth, $isF4 ? 45 : 30));
        $pejabatTable->addRow();
        $pejabatTable->addCell($wPejabat, $headerCellStyle)->addText('Pejabat Pemeriksa', ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::CENTER]);
        $pejabatTable->addCell($wUraian, $headerCellStyle)->addText('Uraian', ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::CENTER]);
        $pejabatTable->addCell($wTtd, $headerCellStyle)->addText('Tanda Tangan', ['bold' => true, 'size' => $tableSize], ['alignment' => Jc::CENTER]);

        foreach (SpmFormConfig::SURAT_2_PEJABAT as $key => $jabatan) {
            $pejabatTable->addRow($isF4 ? 720 : 500);
            $pejabatTable->addCell($wPejabat, ['valign' => 'top'])->addText($jabatan, ['size' => $tableSize]);

            $uraianCell = $pejabatTable->addCell($wUraian, ['valign' => 'top']);
            $this->addMultilineText($uraianCell, (string) ($uraianPejabat[$key] ?? ''), ['size' => $tableSize]);

            $pejabatTable->addCell($wTtd, ['valign' => 'top'])->addText(' ', ['size' => $tableSize]);
        }

        $section->addText('', ['size' => 2], ['spaceAfter' => $smallGap]);

        // 6. Blok Keterangan & Catatan Kaki Surat 2
        $footerNotes = SpmFormConfig::SURAT_2_FOOTER_NOTES;
        $ketRun = $section->addTextRun(['spaceAfter' => 25]);
        $ketRun->addText('Keterangan : ', ['bold' => true, 'size' => $footerSize]);
        $ketRun->addText($footerNotes['keterangan'], ['size' => $footerSize]);

        $section->addText('Catatan :', ['bold' => true, 'size' => $footerSize], ['spaceAfter' => 15]);

        foreach ($footerNotes['catatan'] as $kode => $arti) {
            $section->addText(
                "{$kode} = {$arti}",
                ['size' => $footerSize],
                ['indent' => 0.3, 'spaceAfter' => 10]
            );
        }

        $section->addText(
            $footerNotes['bpjs_note'],
            ['bold' => true, 'size' => $footerSize],
            ['spaceBefore' => 25, 'spaceAfter' => 0]
        );
    }

    /**
     * Render the right-aligned 3-column status box table.
     *
     * @param  array<string, string>  $boxes
     */
    private function addStatusBoxes(
        Section $section,
        array $boxes,
        int $contentWidth,
        float $fontSize,
        int $valueRowHeight,
    ): void {
        $boxTableWidth = (int) round($contentWidth * 0.54);
        $colWidth = (int) round($boxTableWidth / 3);

        $table = $section->addTable([
            'width' => $boxTableWidth,
            'unit' => TblWidth::TWIP,
            'alignment' => JcTable::END,
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMarginTop' => 30,
            'cellMarginBottom' => 30,
            'cellMarginLeft' => 45,
            'cellMarginRight' => 45,
        ]);

        $table->addRow();
        foreach (array_keys($boxes) as $label) {
            $table->addCell($colWidth, ['bgColor' => 'F3F4F6', 'valign' => 'center'])
                ->addText($label, ['bold' => true, 'size' => $fontSize], ['alignment' => Jc::CENTER]);
        }

        $table->addRow($valueRowHeight);
        foreach ($boxes as $value) {
            $table->addCell($colWidth, ['valign' => 'center'])
                ->addText($value !== '' ? $value : ' ', ['size' => $fontSize], ['alignment' => Jc::CENTER]);
        }
    }

    /**
     * Standard bordered table style.
     *
     * @return array<string, int|string>
     */
    private function borderedTableStyle(int $width, int $cellMargin): array
    {
        return [
            'width' => $width,
            'unit' => TblWidth::TWIP,
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMarginTop' => $cellMargin,
            'cellMarginBottom' => $cellMargin,
            'cellMarginLeft' => 55,
            'cellMarginRight' => 55,
        ];
    }

    /**
     * Write multiline text cleanly inside a table cell.
     *
     * @param  array<string, mixed>  $fontStyle
     */
    private function addMultilineText(Cell $cell, string $text, array $fontStyle): void
    {
        $trimmed = trim($text);

        if ($trimmed === '') {
            $cell->addText(' ', $fontStyle);

            return;
        }

        $lines = preg_split('/\r\n|\r|\n/', $trimmed) ?: [$trimmed];

        foreach ($lines as $line) {
            $cell->addText($line, $fontStyle, ['spaceBefore' => 0, 'spaceAfter' => 15]);
        }
    }
}
