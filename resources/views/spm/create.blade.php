<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-lg font-bold text-slate-900 tracking-tight">
                    Buat Surat Ceklis SPM
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Pilih mode surat, lengkapi daftar ceklis, rincian keuangan, dan uraian pejabat pemeriksa.
                </p>
            </div>

            <a href="{{ route('spm.index') }}"
               class="inline-flex items-center justify-center px-3.5 py-2 bg-white border border-slate-300 rounded-md font-semibold text-xs text-slate-700 shadow-xs hover:bg-slate-50 transition">
                &larr; Kembali ke Riwayat
            </a>
        </div>
    </x-slot>

    <div class="py-5 pb-20">
        <div class="max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('spm.store') }}" data-loading-text="Menyimpan dokumen SPM..." data-loading-subtitle="Menghitung rincian dana dan menyimpan berkas ke riwayat...">
                @csrf
                @include('spm._form', [
                    'document' => null,
                    'submitLabel' => 'Simpan Dokumen SPM',
                ])
            </form>
        </div>
    </div>
</x-app-layout>
