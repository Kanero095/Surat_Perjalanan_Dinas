<?php

namespace Database\Factories;

use App\Models\SpmDocument;
use App\Models\User;
use App\Support\SpmFormConfig;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SpmDocument>
 */
class SpmDocumentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $judul = fake()->sentence(4);

        return [
            'user_id' => User::factory(),
            'jenis_surat' => 'surat_1',
            'ukuran_kertas' => 'A4',
            'judul_ringkas' => $judul,
            'data_surat_1' => SpmFormConfig::normalizeDataSurat1([
                'kategori' => ['PERJALANAN DINAS'],
                'ceklis' => [
                    1 => 'A',
                    2 => 'TA',
                    18 => 'TP',
                ],
                'keuangan' => [
                    'kode_nama_kegiatan' => $judul,
                    'pagu' => 10000000,
                    'spm_sebelumnya' => 2000000,
                    'spm_sekarang' => 1500000,
                ],
            ]),
            'data_surat_2' => null,
        ];
    }

    /**
     * Indicate that the document is Surat 1 only.
     */
    public function surat1(): static
    {
        return $this->state(function (array $attributes) {
            $judul = $attributes['judul_ringkas'] ?? fake()->sentence(4);

            return [
                'jenis_surat' => 'surat_1',
                'data_surat_1' => SpmFormConfig::normalizeDataSurat1([
                    'kategori' => ['PERJALANAN DINAS'],
                    'ceklis' => [1 => 'A', 2 => 'A'],
                    'keuangan' => [
                        'kode_nama_kegiatan' => $judul,
                        'pagu' => 10000000,
                        'spm_sebelumnya' => 2000000,
                        'spm_sekarang' => 1500000,
                    ],
                ]),
                'data_surat_2' => null,
            ];
        });
    }

    /**
     * Indicate that the document is Surat 2 only.
     */
    public function surat2(): static
    {
        return $this->state(function (array $attributes) {
            $judul = $attributes['judul_ringkas'] ?? fake()->sentence(4);

            return [
                'jenis_surat' => 'surat_2',
                'data_surat_1' => null,
                'data_surat_2' => SpmFormConfig::normalizeDataSurat2([
                    'ceklis' => [1 => 'A', 24 => 'TP'],
                    'keuangan' => [
                        'nama_kegiatan' => $judul,
                        'pagu' => 50000000,
                        'spm_sebelumnya' => 10000000,
                        'spm_sekarang' => 5000000,
                    ],
                ]),
            ];
        });
    }

    /**
     * Indicate that the document contains both Surat 1 and Surat 2.
     */
    public function keduanya(): static
    {
        return $this->state(function (array $attributes) {
            $judul = $attributes['judul_ringkas'] ?? fake()->sentence(4);

            return [
                'jenis_surat' => 'keduanya',
                'data_surat_1' => SpmFormConfig::normalizeDataSurat1([
                    'kategori' => ['BELANJA BARANG DAN JASA'],
                    'ceklis' => [1 => 'A'],
                    'keuangan' => [
                        'kode_nama_kegiatan' => $judul,
                        'pagu' => 25000000,
                        'spm_sebelumnya' => 5000000,
                        'spm_sekarang' => 3000000,
                    ],
                ]),
                'data_surat_2' => SpmFormConfig::normalizeDataSurat2([
                    'ceklis' => [1 => 'A'],
                    'keuangan' => [
                        'nama_kegiatan' => $judul,
                        'pagu' => 25000000,
                        'spm_sebelumnya' => 5000000,
                        'spm_sekarang' => 3000000,
                    ],
                ]),
            ];
        });
    }
}
