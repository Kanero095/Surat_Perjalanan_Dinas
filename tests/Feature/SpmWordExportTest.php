<?php

use App\Models\SpmDocument;
use App\Models\User;
use App\Services\SpmWordGenerator;
use App\Support\SpmFormConfig;
use Illuminate\Support\Facades\File;

function extractDocxDocumentXml(string $docxBinary): string
{
    $tempFile = tempnam(sys_get_temp_dir(), 'test_docx_');
    file_put_contents($tempFile, $docxBinary);

    $zip = new ZipArchive;
    $opened = $zip->open($tempFile);

    expect($opened)->toBeTrue();

    $xml = $zip->getFromName('word/document.xml');
    $zip->close();
    @unlink($tempFile);

    expect($xml)->toBeString();

    return $xml;
}

describe('word export authentication and validation', function () {
    it('redirects guests to login when requesting word export', function () {
        $document = SpmDocument::factory()->surat1()->create();

        $response = $this->get(route('spm.word', $document));

        $response->assertRedirect(route('login'));
    });

    it('rejects invalid paper query parameters with HTTP 422', function (string $invalidPaper) {
        $user = User::factory()->user()->create();
        $document = SpmDocument::factory()->for($user)->surat1()->create();

        $response = $this->actingAs($user)->get(route('spm.word', [
            'spmDocument' => $document,
            'paper' => $invalidPaper,
        ]));

        $response->assertUnprocessable();
    })->with([
        'letter' => ['LETTER'],
        'a3' => ['A3'],
        'folio' => ['folio'],
    ]);
});

describe('word export generation on-the-fly', function () {
    it('streams valid programmatic docx archives with expected XML content and sections for all modes on A4 and F4', function (
        string $mode,
        string $paper,
        int $expectedSections,
    ) {
        $user = User::factory()->user()->create();

        $document = match ($mode) {
            'surat_1' => SpmDocument::factory()->for($user)->surat1()->create([
                'ukuran_kertas' => $paper,
                'judul_ringkas' => 'Perjalanan Dinas Uji Word',
                'data_surat_1' => SpmFormConfig::normalizeDataSurat1([
                    'kategori' => ['PERJALANAN DINAS', 'HONORARIUM'],
                    'ceklis' => [
                        1 => 'A',
                        5 => 'TA',
                        18 => 'TP',
                    ],
                    'kotak_status' => [
                        'cetak_spp_spm' => 'Cetak',
                        'perbaikan' => '-',
                        'paraf' => 'OK',
                    ],
                    'keuangan' => [
                        'kode_nama_kegiatan' => '1.04.01 - Perjalanan Dinas Uji Word',
                        'pagu' => 25000000,
                        'spm_sebelumnya' => 5000000,
                        'spm_sekarang' => 3500000,
                    ],
                    'uraian_pejabat' => [
                        'kasubbag' => 'Berkas lengkap & sesuai',
                        'sekretaris' => 'Disetujui',
                        'pa_kpa' => 'ACC',
                    ],
                ]),
            ]),
            'surat_2' => SpmDocument::factory()->for($user)->surat2()->create([
                'ukuran_kertas' => $paper,
                'judul_ringkas' => 'Belanja Barang & Jasa Uji Word',
                'data_surat_2' => SpmFormConfig::normalizeDataSurat2([
                    'ceklis' => [
                        1 => 'A',
                        13 => 'A',
                        24 => 'TP',
                        25 => 'A',
                        26 => 'TA',
                    ],
                    'item_tambahan' => [
                        25 => 'Berita Acara Serah Terima Khusus',
                        26 => 'Jaminan Pemeliharaan Tambahan',
                    ],
                    'kotak_status' => [
                        'spp_spm' => 'Siap',
                        'perbaikan' => '-',
                        'paraf' => 'OK',
                    ],
                    'keuangan' => [
                        'nama_kegiatan' => 'Belanja Barang & Jasa Uji Word',
                        'pagu' => 150000000,
                        'spm_sebelumnya' => 40000000,
                        'spm_sekarang' => 60000000,
                    ],
                    'uraian_pejabat' => [
                        'kasubbag' => 'Cek pajak & kontrak OK',
                        'sekretaris' => 'Lanjut',
                        'pa_kpa' => 'Setuju',
                    ],
                ]),
            ]),
            default => SpmDocument::factory()->for($user)->keduanya()->create([
                'ukuran_kertas' => $paper,
                'judul_ringkas' => 'Kegiatan Gabungan Uji Word',
            ]),
        };

        $beforeFiles = collect(File::allFiles(storage_path('app')))
            ->map(fn ($file) => $file->getPathname())
            ->all();

        $response = $this->actingAs($user)->get(route('spm.word', [
            'spmDocument' => $document,
            'paper' => $paper,
        ]));

        $binary = $response->streamedContent();
        $afterFiles = collect(File::allFiles(storage_path('app')))
            ->map(fn ($file) => $file->getPathname())
            ->all();

        $response->assertOk()
            ->assertHeader('Content-Type', SpmWordGenerator::DOCX_MIME)
            ->assertDownload("Ceklis-SPM-{$document->id}-{$paper}.docx");

        expect($binary)->toStartWith('PK')
            ->and($afterFiles)->toBe($beforeFiles);

        $documentXml = extractDocxDocumentXml($binary);

        $dom = new DOMDocument;
        expect($dom->loadXML($documentXml))->toBeTrue();
        expect(substr_count($documentXml, '<w:sectPr'))->toBe($expectedSections);

        if (in_array($mode, ['surat_1', 'keduanya'], true)) {
            expect($documentXml)
                ->toContain('CEKLIS PENERBITAN SURAT PERINTAH MEMBAYAR (SPM)')
                ->toContain('PERJALANAN DINAS, HONORARIUM')
                ->toContain('[ A ]')
                ->toContain('E5E7EB')
                ->toContain('Rp 25.000.000');
        }

        if (in_array($mode, ['surat_2', 'keduanya'], true)) {
            expect($documentXml)
                ->toContain('CEKLIS PENERBITAN SPM')
                ->toContain('Ka Sub Bag Keu')
                ->toContain('BPJS Ketenaga Kerjaan Dilampirkan Saat Permintaan UMK / Awal Pembayaran');
        }

        if ($mode === 'surat_2') {
            expect($documentXml)
                ->toContain('Rp 150.000.000')
                ->toContain('Rp 100.000.000')
                ->toContain('Rp 50.000.000')
                ->toContain('Berita Acara Serah Terima Khusus');
        }
    })->with([
        'surat_1 A4' => ['surat_1', 'A4', 1],
        'surat_1 F4' => ['surat_1', 'F4', 1],
        'surat_2 A4' => ['surat_2', 'A4', 1],
        'surat_2 F4' => ['surat_2', 'F4', 1],
        'keduanya A4' => ['keduanya', 'A4', 2],
        'keduanya F4' => ['keduanya', 'F4', 2],
    ]);

    it('falls back to the document default paper size when paper query parameter is omitted', function () {
        $user = User::factory()->user()->create();
        $document = SpmDocument::factory()->for($user)->surat2()->create([
            'ukuran_kertas' => 'F4',
        ]);

        $response = $this->actingAs($user)->get(route('spm.word', $document));

        $binary = $response->streamedContent();

        $response->assertOk()
            ->assertHeader('Content-Type', SpmWordGenerator::DOCX_MIME)
            ->assertDownload("Ceklis-SPM-{$document->id}-F4.docx");

        expect($binary)->toStartWith('PK');
    });
});

describe('word export ui links', function () {
    it('displays Word A4 and F4 download links on history and edit pages', function () {
        $user = User::factory()->user()->create();
        $document = SpmDocument::factory()->for($user)->surat1()->create();

        $this->actingAs($user)
            ->get(route('spm.index'))
            ->assertOk()
            ->assertSee(route('spm.word', ['spmDocument' => $document, 'paper' => 'A4']), false)
            ->assertSee(route('spm.word', ['spmDocument' => $document, 'paper' => 'F4']), false);

        $this->actingAs($user)
            ->get(route('spm.edit', $document))
            ->assertOk()
            ->assertSee('Word (A4)')
            ->assertSee('Word (F4)')
            ->assertSee(route('spm.word', ['spmDocument' => $document, 'paper' => 'A4']), false)
            ->assertSee(route('spm.word', ['spmDocument' => $document, 'paper' => 'F4']), false);
    });
});
