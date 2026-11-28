<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSpmDocumentRequest;
use App\Http\Requests\UpdateSpmDocumentRequest;
use App\Models\SpmDocument;
use App\Services\SpmPdfGenerator;
use App\Services\SpmWordGenerator;
use App\Support\SpmFormConfig;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SpmDocumentController extends Controller
{
    /**
     * Display a paginated history of SPM documents.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $jenisSurat = $request->string('jenis_surat')->trim()->toString();

        if (! array_key_exists($jenisSurat, SpmFormConfig::JENIS_SURAT_OPTIONS)) {
            $jenisSurat = '';
        }

        $documents = SpmDocument::query()
            ->with('user')
            ->when($search !== '', function ($query) use ($search) {
                $pattern = '%'.Str::lower($search).'%';
                $query->whereRaw('LOWER(judul_ringkas) LIKE ?', [$pattern]);
            })
            ->when($jenisSurat !== '', function ($query) use ($jenisSurat) {
                $query->where('jenis_surat', $jenisSurat);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('spm.index', [
            'documents' => $documents,
            'search' => $search,
            'jenisSurat' => $jenisSurat,
        ]);
    }

    /**
     * Show the form for creating a new SPM document.
     */
    public function create(): View
    {
        return view('spm.create');
    }

    /**
     * Store a newly created SPM document in storage.
     */
    public function store(StoreSpmDocumentRequest $request): RedirectResponse
    {
        $payload = $this->buildDocumentPayload($request->validated());

        $document = $request->user()->spmDocuments()->create($payload);

        return redirect()
            ->route('spm.index')
            ->with('success', "Dokumen SPM \"{$document->judul_ringkas}\" berhasil disimpan.");
    }

    /**
     * Show the form for editing the specified SPM document.
     */
    public function edit(SpmDocument $spmDocument): View
    {
        return view('spm.edit', [
            'document' => $spmDocument,
        ]);
    }

    /**
     * Update the specified SPM document in storage.
     */
    public function update(UpdateSpmDocumentRequest $request, SpmDocument $spmDocument): RedirectResponse
    {
        $payload = $this->buildDocumentPayload($request->validated());

        $spmDocument->update($payload);

        return redirect()
            ->route('spm.index')
            ->with('success', "Dokumen SPM \"{$spmDocument->judul_ringkas}\" berhasil diperbarui.");
    }

    /**
     * Remove the specified SPM document from storage.
     */
    public function destroy(SpmDocument $spmDocument): RedirectResponse
    {
        $judul = $spmDocument->judul_ringkas;
        $spmDocument->delete();

        return redirect()
            ->route('spm.index')
            ->with('success', "Dokumen SPM \"{$judul}\" berhasil dihapus.");
    }

    /**
     * Export the specified SPM document as an on-the-fly PDF download.
     */
    public function exportPdf(Request $request, SpmDocument $spmDocument, SpmPdfGenerator $pdfGenerator): Response
    {
        $paper = $this->resolvePaperSize($request, $spmDocument);

        return $pdfGenerator->download($spmDocument, $paper);
    }

    /**
     * Export the specified SPM document as an on-the-fly Word (.docx) download.
     */
    public function exportWord(Request $request, SpmDocument $spmDocument, SpmWordGenerator $wordGenerator): StreamedResponse
    {
        $paper = $this->resolvePaperSize($request, $spmDocument);

        return $wordGenerator->download($spmDocument, $paper);
    }

    /**
     * Resolve and validate the requested paper size (A4 or F4).
     */
    private function resolvePaperSize(Request $request, SpmDocument $spmDocument): string
    {
        $paper = $request->query('paper');

        if ($paper === null || $paper === '') {
            $paper = $spmDocument->ukuran_kertas ?: 'A4';
        }

        $paper = strtoupper((string) $paper);

        if (! array_key_exists($paper, SpmFormConfig::UKURAN_KERTAS_OPTIONS)) {
            abort(422, 'Ukuran kertas tidak valid. Hanya mendukung A4 atau F4.');
        }

        return $paper;
    }

    /**
     * Build normalized document attributes with backend financial calculations.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function buildDocumentPayload(array $validated): array
    {
        $jenisSurat = (string) $validated['jenis_surat'];
        $ukuranKertas = (string) $validated['ukuran_kertas'];

        $dataSurat1 = in_array($jenisSurat, ['surat_1', 'keduanya'], true)
            ? SpmFormConfig::normalizeDataSurat1($validated['data_surat_1'] ?? [])
            : null;

        $dataSurat2 = in_array($jenisSurat, ['surat_2', 'keduanya'], true)
            ? SpmFormConfig::normalizeDataSurat2($validated['data_surat_2'] ?? [])
            : null;

        $judulRingkas = match ($jenisSurat) {
            'surat_1' => (string) ($dataSurat1['keuangan']['kode_nama_kegiatan'] ?? ''),
            'surat_2' => (string) ($dataSurat2['keuangan']['nama_kegiatan'] ?? ''),
            default => (string) (($dataSurat1['keuangan']['kode_nama_kegiatan'] ?? '') !== ''
                ? $dataSurat1['keuangan']['kode_nama_kegiatan']
                : ($dataSurat2['keuangan']['nama_kegiatan'] ?? '')),
        };

        return [
            'jenis_surat' => $jenisSurat,
            'ukuran_kertas' => $ukuranKertas,
            'judul_ringkas' => $judulRingkas,
            'data_surat_1' => $dataSurat1,
            'data_surat_2' => $dataSurat2,
        ];
    }
}
