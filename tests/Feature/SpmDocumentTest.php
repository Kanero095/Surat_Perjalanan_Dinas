<?php

use App\Models\SpmDocument;
use App\Models\User;
use App\Support\SpmFormConfig;

describe('access control', function () {
    it('redirects guests to login for all spm endpoints', function (string $method, string $uri) {
        $document = SpmDocument::factory()->surat1()->create();
        $resolvedUri = str_replace('{spmDocument}', (string) $document->id, $uri);

        $response = $this->call($method, $resolvedUri);

        $response->assertRedirect(route('login'));
    })->with([
        'index' => ['GET', '/spm'],
        'create' => ['GET', '/spm/create'],
        'store' => ['POST', '/spm'],
        'edit' => ['GET', '/spm/{spmDocument}/edit'],
        'update' => ['PUT', '/spm/{spmDocument}'],
        'destroy' => ['DELETE', '/spm/{spmDocument}'],
    ]);

    it('allows both admin and standard users to access spm pages and navigation links', function (string $role) {
        $account = $role === 'admin'
            ? User::factory()->admin()->create()
            : User::factory()->user()->create();

        $this->actingAs($account)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Riwayat SPM')
            ->assertSee('Buat Surat')
            ->assertSee(route('spm.index'))
            ->assertSee(route('spm.create'));

        $this->actingAs($account)
            ->get(route('spm.index'))
            ->assertOk();

        $this->actingAs($account)
            ->get(route('spm.create'))
            ->assertOk();
    })->with([
        'admin' => ['admin'],
        'user' => ['user'],
    ]);
});

describe('creating spm documents', function () {
    it('stores a surat_1 document, recomputes financial totals on backend, and nullifies data_surat_2', function () {
        $user = User::factory()->user()->create();

        $response = $this->actingAs($user)->post(route('spm.store'), [
            'jenis_surat' => 'surat_1',
            'ukuran_kertas' => 'A4',
            'data_surat_1' => [
                'kategori' => ['PERJALANAN DINAS', 'HONORARIUM'],
                'ceklis' => [
                    '1' => 'A',
                    '2' => 'TA',
                    '18' => 'TP',
                ],
                'kotak_status' => [
                    'cetak_spp_spm' => 'Ya',
                    'perbaikan' => '-',
                    'paraf' => 'OK',
                ],
                'keuangan' => [
                    'kode_nama_kegiatan' => '5.1.02.04 - Perjalanan Dinas Biasa',
                    'pagu' => 15000000,
                    'spm_sebelumnya' => 4000000,
                    'spm_sekarang' => 2500000,
                    'jumlah' => 999999999,
                    'sisa' => 1,
                ],
                'uraian_pejabat' => [
                    'kasubbag' => 'Berkas lengkap',
                    'sekretaris' => 'Setuju diproses',
                    'pa_kpa' => 'ACC',
                ],
            ],
            'data_surat_2' => [
                'keuangan' => [
                    'nama_kegiatan' => 'Seharusnya diabaikan',
                ],
            ],
        ]);

        $response->assertRedirect(route('spm.index'))
            ->assertSessionHas('success');

        $document = SpmDocument::first();

        expect($document)->not->toBeNull()
            ->and($document->user_id)->toBe($user->id)
            ->and($document->jenis_surat)->toBe('surat_1')
            ->and($document->ukuran_kertas)->toBe('A4')
            ->and($document->judul_ringkas)->toBe('5.1.02.04 - Perjalanan Dinas Biasa')
            ->and($document->data_surat_2)->toBeNull()
            ->and($document->data_surat_1['kategori'])->toBe(['PERJALANAN DINAS', 'HONORARIUM'])
            ->and($document->data_surat_1['ceklis'][1])->toBe('A')
            ->and($document->data_surat_1['ceklis'][2])->toBe('TA')
            ->and($document->data_surat_1['ceklis'][18])->toBe('TP')
            ->and($document->data_surat_1['ceklis'][10])->toBe('')
            ->and($document->data_surat_1['keuangan']['pagu'])->toBe(15000000)
            ->and($document->data_surat_1['keuangan']['spm_sebelumnya'])->toBe(4000000)
            ->and($document->data_surat_1['keuangan']['spm_sekarang'])->toBe(2500000)
            ->and($document->data_surat_1['keuangan']['jumlah'])->toBe(6500000)
            ->and($document->data_surat_1['keuangan']['sisa'])->toBe(8500000);
    });

    it('stores a surat_2 document with optional items 25-26, recomputes totals, and nullifies data_surat_1', function () {
        $user = User::factory()->user()->create();

        $response = $this->actingAs($user)->post(route('spm.store'), [
            'jenis_surat' => 'surat_2',
            'ukuran_kertas' => 'F4',
            'data_surat_2' => [
                'ceklis' => [
                    '1' => 'A',
                    '24' => 'TP',
                    '25' => 'A',
                    '26' => 'TA',
                ],
                'item_tambahan' => [
                    '25' => 'Berita Acara Serah Terima Barang',
                    '26' => 'Jaminan Pemeliharaan',
                ],
                'kotak_status' => [
                    'spp_spm' => 'Cetak',
                    'perbaikan' => '',
                    'paraf' => 'Paraf PPK',
                ],
                'keuangan' => [
                    'nama_kegiatan' => 'Pengadaan Komputer Kantor',
                    'pagu' => 100000000,
                    'spm_sebelumnya' => 30000000,
                    'spm_sekarang' => 45000000,
                ],
                'uraian_pejabat' => [
                    'kasubbag' => 'Cek pajak sesuai',
                    'sekretaris' => 'Lanjut',
                    'pa_kpa' => 'Disetujui',
                ],
            ],
        ]);

        $response->assertRedirect(route('spm.index'))
            ->assertSessionHas('success');

        $document = SpmDocument::first();

        expect($document)->not->toBeNull()
            ->and($document->jenis_surat)->toBe('surat_2')
            ->and($document->ukuran_kertas)->toBe('F4')
            ->and($document->judul_ringkas)->toBe('Pengadaan Komputer Kantor')
            ->and($document->data_surat_1)->toBeNull()
            ->and($document->data_surat_2['ceklis'][1])->toBe('A')
            ->and($document->data_surat_2['ceklis'][24])->toBe('TP')
            ->and($document->data_surat_2['ceklis'][25])->toBe('A')
            ->and($document->data_surat_2['ceklis'][26])->toBe('TA')
            ->and($document->data_surat_2['item_tambahan'][25])->toBe('Berita Acara Serah Terima Barang')
            ->and($document->data_surat_2['item_tambahan'][26])->toBe('Jaminan Pemeliharaan')
            ->and($document->data_surat_2['keuangan']['jumlah'])->toBe(75000000)
            ->and($document->data_surat_2['keuangan']['sisa'])->toBe(25000000);
    });

    it('stores a keduanya document with independent backend calculations for both forms', function () {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('spm.store'), [
            'jenis_surat' => 'keduanya',
            'ukuran_kertas' => 'F4',
            'data_surat_1' => [
                'kategori' => ['BELANJA BARANG DAN JASA'],
                'ceklis' => ['1' => 'A'],
                'keuangan' => [
                    'kode_nama_kegiatan' => 'Pembangunan PSU Kawasan Permukiman',
                    'pagu' => 50000000,
                    'spm_sebelumnya' => 10000000,
                    'spm_sekarang' => 15000000,
                ],
                'uraian_pejabat' => [
                    'kasubbag' => 'Uraian Surat 1',
                    'sekretaris' => 'OK',
                    'pa_kpa' => 'ACC',
                ],
            ],
            'data_surat_2' => [
                'ceklis' => ['1' => 'A', '18' => 'A'],
                'keuangan' => [
                    'nama_kegiatan' => 'Pembangunan PSU Kawasan Permukiman - Tahap II',
                    'pagu' => 60000000,
                    'spm_sebelumnya' => 20000000,
                    'spm_sekarang' => 12500000,
                ],
                'uraian_pejabat' => [
                    'kasubbag' => 'Uraian Khusus Surat 2',
                    'sekretaris' => 'OK',
                    'pa_kpa' => 'ACC',
                ],
            ],
        ]);

        $response->assertRedirect(route('spm.index'))
            ->assertSessionHas('success');

        $document = SpmDocument::first();

        expect($document)->not->toBeNull()
            ->and($document->jenis_surat)->toBe('keduanya')
            ->and($document->ukuran_kertas)->toBe('F4')
            ->and($document->judul_ringkas)->toBe('Pembangunan PSU Kawasan Permukiman')
            ->and($document->data_surat_1['keuangan']['jumlah'])->toBe(25000000)
            ->and($document->data_surat_1['keuangan']['sisa'])->toBe(25000000)
            ->and($document->data_surat_2['keuangan']['jumlah'])->toBe(32500000)
            ->and($document->data_surat_2['keuangan']['sisa'])->toBe(27500000)
            ->and($document->data_surat_2['uraian_pejabat']['kasubbag'])->toBe('Uraian Khusus Surat 2');
    });

    it('validates mode, paper size, required kegiatan, and numeric fields', function () {
        $user = User::factory()->user()->create();

        $response = $this->actingAs($user)->post(route('spm.store'), [
            'jenis_surat' => 'surat_1',
            'ukuran_kertas' => 'LETTER',
            'data_surat_1' => [
                'kategori' => ['KATEGORI_TIDAK_VALID'],
                'ceklis' => ['1' => 'INVALID'],
                'keuangan' => [
                    'kode_nama_kegiatan' => '',
                    'pagu' => -500,
                    'spm_sebelumnya' => 'abc',
                ],
            ],
        ]);

        $response->assertSessionHasErrors([
            'ukuran_kertas',
            'data_surat_1.kategori.0',
            'data_surat_1.ceklis.1',
            'data_surat_1.keuangan.kode_nama_kegiatan',
            'data_surat_1.keuangan.pagu',
            'data_surat_1.keuangan.spm_sebelumnya',
        ]);

        expect(SpmDocument::count())->toBe(0);
    });
});

describe('editing and updating spm documents', function () {
    it('renders edit view with diff-aware smart auto-sync initialization for keduanya mode', function () {
        $user = User::factory()->user()->create();
        $document = SpmDocument::factory()->for($user)->keduanya()->create([
            'judul_ringkas' => 'Kegiatan Gabungan Awal',
        ]);

        $response = $this->actingAs($user)->get(route('spm.edit', $document));

        $response->assertOk()
            ->assertSee('Edit Dokumen SPM')
            ->assertSee('Sinkronkan ulang dari Surat 1')
            ->assertSee('initializeManualFromDiff', false);
    });

    it('updates a document across mode transitions, recalculates totals, and clears unused payload', function () {
        $creator = User::factory()->user()->create();
        $editor = User::factory()->admin()->create();
        $document = SpmDocument::factory()->for($creator)->keduanya()->create([
            'judul_ringkas' => 'Judul Lama',
        ]);

        $response = $this->actingAs($editor)->put(route('spm.update', $document), [
            'jenis_surat' => 'surat_2',
            'ukuran_kertas' => 'F4',
            'data_surat_2' => [
                'ceklis' => ['1' => 'A', '2' => 'A'],
                'item_tambahan' => ['25' => 'Lampiran Tambahan', '26' => ''],
                'keuangan' => [
                    'nama_kegiatan' => 'Pengadaan Alat Ukur Lapangan',
                    'pagu' => 40000000,
                    'spm_sebelumnya' => 12000000,
                    'spm_sekarang' => 8000000,
                ],
                'uraian_pejabat' => [
                    'kasubbag' => 'Diperiksa',
                    'sekretaris' => '',
                    'pa_kpa' => '',
                ],
            ],
        ]);

        $response->assertRedirect(route('spm.index'))
            ->assertSessionHas('success');

        $document->refresh();

        expect($document->user_id)->toBe($creator->id)
            ->and($document->jenis_surat)->toBe('surat_2')
            ->and($document->ukuran_kertas)->toBe('F4')
            ->and($document->judul_ringkas)->toBe('Pengadaan Alat Ukur Lapangan')
            ->and($document->data_surat_1)->toBeNull()
            ->and($document->data_surat_2['keuangan']['jumlah'])->toBe(20000000)
            ->and($document->data_surat_2['keuangan']['sisa'])->toBe(20000000);
    });
});

describe('deleting spm documents', function () {
    it('deletes an spm document and redirects back to history', function () {
        $user = User::factory()->user()->create();
        $document = SpmDocument::factory()->for($user)->surat1()->create();

        $response = $this->actingAs($user)->delete(route('spm.destroy', $document));

        $response->assertRedirect(route('spm.index'))
            ->assertSessionHas('success');

        $this->assertModelMissing($document);
    });
});

describe('history listing, searching, and filtering', function () {
    it('searches by judul_ringkas case-insensitively and filters by jenis_surat', function () {
        $user = User::factory()->user()->create();

        SpmDocument::factory()->for($user)->surat1()->create([
            'judul_ringkas' => 'Perjalanan Dinas Jakarta',
        ]);
        SpmDocument::factory()->for($user)->surat2()->create([
            'judul_ringkas' => 'Pengadaan Meubelair Kantor',
        ]);
        SpmDocument::factory()->for($user)->keduanya()->create([
            'judul_ringkas' => 'Pengadaan Perjalanan Dinas Khusus',
        ]);

        $this->actingAs($user)
            ->get(route('spm.index', ['search' => 'PENGADAAN']))
            ->assertOk()
            ->assertSee('Pengadaan Meubelair Kantor')
            ->assertSee('Pengadaan Perjalanan Dinas Khusus')
            ->assertDontSee('Perjalanan Dinas Jakarta');

        $this->actingAs($user)
            ->get(route('spm.index', ['jenis_surat' => 'surat_2']))
            ->assertOk()
            ->assertSee('Pengadaan Meubelair Kantor')
            ->assertDontSee('Perjalanan Dinas Jakarta')
            ->assertDontSee('Pengadaan Perjalanan Dinas Khusus');

        $this->actingAs($user)
            ->get(route('spm.index', ['search' => 'pengadaan', 'jenis_surat' => 'keduanya']))
            ->assertOk()
            ->assertSee('Pengadaan Perjalanan Dinas Khusus')
            ->assertDontSee('Pengadaan Meubelair Kantor');
    });

    it('escapes html in judul_ringkas and renders pdf/word placeholders', function () {
        $user = User::factory()->user()->create();

        SpmDocument::factory()->for($user)->surat1()->create([
            'judul_ringkas' => '<script>alert("xss")</script> Kegiatan Uji',
        ]);

        $response = $this->actingAs($user)->get(route('spm.index'));

        $response->assertOk()
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt; Kegiatan Uji', false)
            ->assertDontSee('<script>alert("xss")</script>', false)
            ->assertSee('PDF')
            ->assertSee('Word');
    });
});

describe('form configuration contract', function () {
    it('defines all official SPEC.md items, categories, and pemeriksa labels', function () {
        expect(SpmFormConfig::SURAT_1_KATEGORI)->toHaveCount(3)
            ->and(SpmFormConfig::SURAT_1_ITEMS)->toHaveCount(18)
            ->and(SpmFormConfig::SURAT_1_ITEMS[1])->toBe('Pengantar SP2D')
            ->and(SpmFormConfig::SURAT_1_ITEMS[18])->toBe('Surat Pernyataan SPM LS')
            ->and(SpmFormConfig::SURAT_2_ITEMS)->toHaveCount(24)
            ->and(SpmFormConfig::SURAT_2_ITEMS[1])->toBe('Pengantar SP2D')
            ->and(SpmFormConfig::SURAT_2_ITEMS[24])->toBe('Fotocopy SP2D Pembayaran Sebelumnya')
            ->and(SpmFormConfig::SURAT_2_OPTIONAL_ITEM_NUMBERS)->toBe([25, 26])
            ->and(SpmFormConfig::SURAT_1_PEJABAT)->toHaveKeys(['kasubbag', 'sekretaris', 'pa_kpa'])
            ->and(SpmFormConfig::SURAT_2_PEJABAT)->toHaveKeys(['kasubbag', 'sekretaris', 'pa_kpa']);
    });
});
