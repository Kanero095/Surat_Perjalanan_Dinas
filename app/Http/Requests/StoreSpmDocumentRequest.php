<?php

namespace App\Http\Requests;

use App\Support\SpmFormConfig;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSpmDocumentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $jenisSurat = (string) $this->input('jenis_surat', '');
        $requiresSurat1 = in_array($jenisSurat, ['surat_1', 'keduanya'], true);
        $requiresSurat2 = in_array($jenisSurat, ['surat_2', 'keduanya'], true);

        $rules = [
            'jenis_surat' => ['required', 'string', Rule::in(array_keys(SpmFormConfig::JENIS_SURAT_OPTIONS))],
            'ukuran_kertas' => ['required', 'string', Rule::in(array_keys(SpmFormConfig::UKURAN_KERTAS_OPTIONS))],
        ];

        $validCeklis = array_merge([''], array_keys(SpmFormConfig::CEKLIS_OPTIONS));

        if ($requiresSurat1) {
            $rules = array_merge($rules, [
                'data_surat_1' => ['required', 'array'],
                'data_surat_1.kategori' => ['nullable', 'array'],
                'data_surat_1.kategori.*' => ['string', Rule::in(SpmFormConfig::SURAT_1_KATEGORI)],
                'data_surat_1.ceklis' => ['nullable', 'array'],
                'data_surat_1.ceklis.*' => ['nullable', 'string', Rule::in($validCeklis)],
                'data_surat_1.kotak_status' => ['nullable', 'array'],
                'data_surat_1.kotak_status.cetak_spp_spm' => ['nullable', 'string', 'max:255'],
                'data_surat_1.kotak_status.perbaikan' => ['nullable', 'string', 'max:255'],
                'data_surat_1.kotak_status.paraf' => ['nullable', 'string', 'max:255'],
                'data_surat_1.keuangan' => ['required', 'array'],
                'data_surat_1.keuangan.kode_nama_kegiatan' => ['required', 'string', 'max:255'],
                'data_surat_1.keuangan.pagu' => ['nullable', 'numeric', 'min:0'],
                'data_surat_1.keuangan.spm_sebelumnya' => ['nullable', 'numeric', 'min:0'],
                'data_surat_1.keuangan.spm_sekarang' => ['nullable', 'numeric', 'min:0'],
                'data_surat_1.uraian_pejabat' => ['nullable', 'array'],
                'data_surat_1.uraian_pejabat.kasubbag' => ['nullable', 'string', 'max:2000'],
                'data_surat_1.uraian_pejabat.sekretaris' => ['nullable', 'string', 'max:2000'],
                'data_surat_1.uraian_pejabat.pa_kpa' => ['nullable', 'string', 'max:2000'],
            ]);
        }

        if ($requiresSurat2) {
            $rules = array_merge($rules, [
                'data_surat_2' => ['required', 'array'],
                'data_surat_2.ceklis' => ['nullable', 'array'],
                'data_surat_2.ceklis.*' => ['nullable', 'string', Rule::in($validCeklis)],
                'data_surat_2.item_tambahan' => ['nullable', 'array'],
                'data_surat_2.item_tambahan.25' => ['nullable', 'string', 'max:255'],
                'data_surat_2.item_tambahan.26' => ['nullable', 'string', 'max:255'],
                'data_surat_2.kotak_status' => ['nullable', 'array'],
                'data_surat_2.kotak_status.spp_spm' => ['nullable', 'string', 'max:255'],
                'data_surat_2.kotak_status.perbaikan' => ['nullable', 'string', 'max:255'],
                'data_surat_2.kotak_status.paraf' => ['nullable', 'string', 'max:255'],
                'data_surat_2.keuangan' => ['required', 'array'],
                'data_surat_2.keuangan.nama_kegiatan' => ['required', 'string', 'max:255'],
                'data_surat_2.keuangan.pagu' => ['nullable', 'numeric', 'min:0'],
                'data_surat_2.keuangan.spm_sebelumnya' => ['nullable', 'numeric', 'min:0'],
                'data_surat_2.keuangan.spm_sekarang' => ['nullable', 'numeric', 'min:0'],
                'data_surat_2.uraian_pejabat' => ['nullable', 'array'],
                'data_surat_2.uraian_pejabat.kasubbag' => ['nullable', 'string', 'max:2000'],
                'data_surat_2.uraian_pejabat.sekretaris' => ['nullable', 'string', 'max:2000'],
                'data_surat_2.uraian_pejabat.pa_kpa' => ['nullable', 'string', 'max:2000'],
            ]);
        }

        return $rules;
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'jenis_surat' => 'mode surat',
            'ukuran_kertas' => 'ukuran kertas',
            'data_surat_1.keuangan.kode_nama_kegiatan' => 'kode kegiatan / nama pekerjaan (Surat 1)',
            'data_surat_1.keuangan.pagu' => 'pagu rekening belanja / kontrak (Surat 1)',
            'data_surat_1.keuangan.spm_sebelumnya' => 'SPM sebelumnya (Surat 1)',
            'data_surat_1.keuangan.spm_sekarang' => 'SPM sekarang (Surat 1)',
            'data_surat_2.keuangan.nama_kegiatan' => 'nama kegiatan / pekerjaan (Surat 2)',
            'data_surat_2.keuangan.pagu' => 'pagu anggaran / kontrak (Surat 2)',
            'data_surat_2.keuangan.spm_sebelumnya' => 'SPM sebelumnya (Surat 2)',
            'data_surat_2.keuangan.spm_sekarang' => 'SPM sekarang (Surat 2)',
        ];
    }
}
