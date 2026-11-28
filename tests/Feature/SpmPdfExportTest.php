<?php

use App\Models\SpmDocument;
use App\Models\User;
use App\Support\SpmFormConfig;
use Illuminate\Support\Facades\File;

function countPdfPages(string $pdfBinary): int
{
    preg_match_all('/\/Type\s*\/Page\b(?!s)/', $pdfBinary, $matches);

    return count($matches[0]);
}

describe('pdf export authentication and validation', function () {
    it('redirects guests to login when requesting pdf export', function () {
        $document = SpmDocument::factory()->surat1()->create();

        $response = $this->get(route('spm.pdf', $document));

        $response->assertRedirect(route('login'));
    });

    it('rejects invalid paper query parameters with HTTP 422', function (string $invalidPaper) {
        $user = User::factory()->user()->create();
        $document = SpmDocument::factory()->for($user)->surat1()->create();

        $response = $this->actingAs($user)->get(route('spm.pdf', [
            'spmDocument' => $document,
            'paper' => $invalidPaper,
        ]));

        $response->assertUnprocessable();
    })->with([
        'letter' => ['LETTER'],
        'a3' => ['A3'],
        'unknown' => ['folio'],
    ]);
});

describe('pdf export generation on-the-fly', function () {
    it('streams valid 1-page or 2-page PDFs for all document modes on A4 and F4 without saving to disk', function (
        string $mode,
        string $paper,
        int $expectedPages,
    ) {
        $user = User::factory()->user()->create();

        $factory = SpmDocument::factory()->for($user)->state([
            'ukuran_kertas' => $paper,
            'judul_ringkas' => 'Pengadaan dan Perjalanan Dinas Uji PDF Lengkap',
        ]);

        $document = match ($mode) {
            'surat_1' => $factory->surat1()->create([
                'data_surat_1' => SpmFormConfig::normalizeDataSurat1([
                    'kategori' => ['PERJALANAN DINAS', 'HONORARIUM'],
                    'ceklis' => [
                        1 => 'A',
                        5 => 'TA',
                        12 => 'TP',
                        18 => 'A',
                    ],
                    'kotak_status' => [
                        'cetak_spp_spm' => 'OK',
                        'perbaikan' => '-',
                        'paraf' => 'Paraf',
                    ],
                    'keuangan' => [
                        'kode_nama_kegiatan' => '1.04.01.2.02.0001 - Belanja Perjalanan Dinas Dalam Daerah',
                        'pagu' => 25000000,
                        'spm_sebelumnya' => 5000000,
                        'spm_sekarang' => 3500000,
                    ],
                    'uraian_pejabat' => [
                        'kasubbag' => 'Kelengkapan dokumen telah diperiksa.',
                        'sekretaris' => 'Setuju diterbitkan SPM.',
                        'pa_kpa' => 'ACC.',
                    ],
                ]),
            ]),
            'surat_2' => $factory->surat2()->create([
                'data_surat_2' => SpmFormConfig::normalizeDataSurat2([
                    'ceklis' => [
                        1 => 'A',
                        8 => 'TA',
                        17 => 'A',
                        24 => 'TP',
                        25 => 'A',
                        26 => 'TP',
                    ],
                    'item_tambahan' => [
                        25 => 'Berita Acara Pemeriksaan Hasil Pekerjaan',
                        26 => 'Surat Jaminan Pemeliharaan',
                    ],
                    'kotak_status' => [
                        'spp_spm' => 'Cetak',
                        'perbaikan' => '-',
                        'paraf' => 'OK',
                    ],
                    'keuangan' => [
                        'nama_kegiatan' => 'Pengadaan Peralatan dan Mesin Dinas Perkim Prov. Sumsel',
                        'pagu' => 150000000,
                        'spm_sebelumnya' => 40000000,
                        'spm_sekarang' => 60000000,
                    ],
                    'uraian_pejabat' => [
                        'kasubbag' => 'Dokumen kontrak dan pajak sesuai.',
                        'sekretaris' => 'Lanjut proses SPM.',
                        'pa_kpa' => 'Disetujui.',
                    ],
                ]),
            ]),
            default => $factory->keduanya()->create(),
        };

        $beforeFiles = collect(File::allFiles(storage_path('app')))
            ->map(fn ($file) => $file->getPathname())
            ->all();

        $response = $this->actingAs($user)->get(route('spm.pdf', [
            'spmDocument' => $document,
            'paper' => $paper,
        ]));

        $content = $response->getContent();
        $afterFiles = collect(File::allFiles(storage_path('app')))
            ->map(fn ($file) => $file->getPathname())
            ->all();

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertDownload("Ceklis-SPM-{$document->id}-{$paper}.pdf");

        expect($content)->toStartWith('%PDF-')
            ->and(countPdfPages($content))->toBe($expectedPages)
            ->and($afterFiles)->toBe($beforeFiles);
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
        $document = SpmDocument::factory()->for($user)->surat1()->create([
            'ukuran_kertas' => 'F4',
        ]);

        $response = $this->actingAs($user)->get(route('spm.pdf', $document));

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertDownload("Ceklis-SPM-{$document->id}-F4.pdf");

        expect($response->getContent())->toStartWith('%PDF-');
    });
});

describe('pdf export ui links', function () {
    it('displays PDF A4 and F4 download links on history and edit pages', function () {
        $user = User::factory()->user()->create();
        $document = SpmDocument::factory()->for($user)->surat1()->create();

        $this->actingAs($user)
            ->get(route('spm.index'))
            ->assertOk()
            ->assertSee(route('spm.pdf', ['spmDocument' => $document, 'paper' => 'A4']), false)
            ->assertSee(route('spm.pdf', ['spmDocument' => $document, 'paper' => 'F4']), false);

        $this->actingAs($user)
            ->get(route('spm.edit', $document))
            ->assertOk()
            ->assertSee('PDF (A4)')
            ->assertSee('PDF (F4)')
            ->assertSee(route('spm.pdf', ['spmDocument' => $document, 'paper' => 'A4']), false)
            ->assertSee(route('spm.pdf', ['spmDocument' => $document, 'paper' => 'F4']), false);
    });
});
