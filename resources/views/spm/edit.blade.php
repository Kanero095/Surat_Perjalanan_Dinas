<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <div class="min-w-0">
                <h1 class="text-lg font-bold text-slate-900 tracking-tight">
                    Edit Dokumen SPM
                </h1>
                <p class="text-xs text-slate-500 mt-0.5 truncate">
                    Perbarui isi ceklis dan rincian dana untuk <strong class="text-slate-700">{{ $document->judul_ringkas }}</strong>.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                <a href="{{ route('spm.pdf', ['spmDocument' => $document, 'paper' => 'A4']) }}"
                   data-export-download
                   data-export-label="Membuat dokumen PDF (A4)..."
                   data-export-filename="Ceklis-SPM-{{ $document->id }}-A4.pdf"
                   class="inline-flex items-center px-3 py-1.5 bg-rose-600 border border-transparent rounded-md font-semibold text-xs text-white shadow-xs hover:bg-rose-700 transition">
                    PDF (A4)
                </a>

                <a href="{{ route('spm.pdf', ['spmDocument' => $document, 'paper' => 'F4']) }}"
                   data-export-download
                   data-export-label="Membuat dokumen PDF (F4)..."
                   data-export-filename="Ceklis-SPM-{{ $document->id }}-F4.pdf"
                   class="inline-flex items-center px-3 py-1.5 bg-rose-50 border border-rose-200 rounded-md font-semibold text-xs text-rose-700 hover:bg-rose-100 transition">
                    PDF (F4)
                </a>

                <a href="{{ route('spm.word', ['spmDocument' => $document, 'paper' => 'A4']) }}"
                   data-export-download
                   data-export-label="Membuat dokumen Word (A4)..."
                   data-export-filename="Ceklis-SPM-{{ $document->id }}-A4.docx"
                   class="inline-flex items-center px-3 py-1.5 bg-civic-600 border border-transparent rounded-md font-semibold text-xs text-white shadow-xs hover:bg-civic-700 transition">
                    Word (A4)
                </a>

                <a href="{{ route('spm.word', ['spmDocument' => $document, 'paper' => 'F4']) }}"
                   data-export-download
                   data-export-label="Membuat dokumen Word (F4)..."
                   data-export-filename="Ceklis-SPM-{{ $document->id }}-F4.docx"
                   class="inline-flex items-center px-3 py-1.5 bg-civic-50 border border-civic-200 rounded-md font-semibold text-xs text-civic-700 hover:bg-civic-100 transition">
                    Word (F4)
                </a>

                <a href="{{ route('spm.index') }}"
                   class="inline-flex items-center px-3 py-1.5 bg-white border border-slate-300 rounded-md font-semibold text-xs text-slate-700 shadow-xs hover:bg-slate-50 transition ms-1">
                    &larr; Riwayat
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-5 pb-20">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('spm.update', $document) }}" data-loading-text="Menyimpan perubahan dokumen SPM..." data-loading-subtitle="Memperbarui rincian ceklis dan perhitungan dana...">
                @csrf
                @method('PUT')
                @include('spm._form', [
                    'document' => $document,
                    'submitLabel' => 'Simpan Perubahan',
                ])
            </form>
        </div>
    </div>
</x-app-layout>
