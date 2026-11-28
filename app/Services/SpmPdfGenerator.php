<?php

namespace App\Services;

use App\Models\SpmDocument;
use App\Support\SpmFormConfig;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPdfWrapper;
use Illuminate\Http\Response;
use InvalidArgumentException;

class SpmPdfGenerator
{
    /**
     * Dimensi kertas F4 (Folio) dalam point (215 mm x 330 mm).
     *
     * @var array{0: float, 1: float, 2: float, 3: float}
     */
    public const F4_PAPER_POINTS = [0.0, 0.0, 609.45, 935.43];

    /**
     * Build DomPDF instance for the given SPM document and paper size.
     */
    public function make(SpmDocument $document, string $paper): DomPdfWrapper
    {
        $normalizedPaper = strtoupper($paper);

        if (! array_key_exists($normalizedPaper, SpmFormConfig::UKURAN_KERTAS_OPTIONS)) {
            throw new InvalidArgumentException("Ukuran kertas tidak didukung: {$paper}");
        }

        $dataSurat1 = in_array($document->jenis_surat, ['surat_1', 'keduanya'], true)
            ? SpmFormConfig::normalizeDataSurat1($document->data_surat_1)
            : null;

        $dataSurat2 = in_array($document->jenis_surat, ['surat_2', 'keduanya'], true)
            ? SpmFormConfig::normalizeDataSurat2($document->data_surat_2)
            : null;

        $pdf = Pdf::loadView('spm.pdf.document', [
            'document' => $document,
            'paper' => $normalizedPaper,
            'dataSurat1' => $dataSurat1,
            'dataSurat2' => $dataSurat2,
        ])->setOption([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => false,
            'defaultFont' => 'DejaVu Sans',
        ]);

        if ($normalizedPaper === 'F4') {
            $pdf->setPaper(self::F4_PAPER_POINTS, 'portrait');
        } else {
            $pdf->setPaper('a4', 'portrait');
        }

        return $pdf;
    }

    /**
     * Stream/download PDF on-the-fly without persisting any file to storage.
     */
    public function download(SpmDocument $document, string $paper): Response
    {
        $normalizedPaper = strtoupper($paper);
        $filename = $this->filename($document, $normalizedPaper);

        return $this->make($document, $normalizedPaper)->download($filename);
    }

    /**
     * Generate a clean, descriptive PDF filename.
     */
    public function filename(SpmDocument $document, string $paper): string
    {
        return sprintf('Ceklis-SPM-%d-%s.pdf', $document->id, strtoupper($paper));
    }
}
