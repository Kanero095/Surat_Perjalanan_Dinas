<?php

use App\Models\SpmDocument;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Hash;

it('casts json document payloads to arrays and defaults paper size to A4', function () {
    $user = User::factory()->create();

    $document = SpmDocument::create([
        'user_id' => $user->id,
        'jenis_surat' => 'surat_1',
        'judul_ringkas' => 'Perjalanan Dinas Luar Daerah',
        'data_surat_1' => [
            'kategori' => ['PERJALANAN DINAS'],
            'ceklis' => ['1' => 'A', '2' => 'TA'],
        ],
        'data_surat_2' => null,
    ]);

    $fresh = $document->fresh();

    expect($fresh->ukuran_kertas)->toBe('A4')
        ->and($fresh->data_surat_1)->toBe([
            'kategori' => ['PERJALANAN DINAS'],
            'ceklis' => ['1' => 'A', '2' => 'TA'],
        ])
        ->and($fresh->data_surat_2)->toBeNull();
});

it('links spm documents with users and cascades deletes', function () {
    $user = User::factory()->create();
    $document = SpmDocument::factory()->for($user)->create([
        'jenis_surat' => 'keduanya',
        'ukuran_kertas' => 'F4',
    ]);

    expect($document->user->is($user))->toBeTrue()
        ->and($user->spmDocuments)->toHaveCount(1)
        ->and($user->spmDocuments->first()->is($document))->toBeTrue();

    $user->delete();

    $this->assertModelMissing($document);
});

it('seeds initial admin and user accounts idempotently', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    expect(User::count())->toBe(2);

    $admin = User::where('email', 'admin@spm.local')->first();
    $user = User::where('email', 'user@spm.local')->first();

    expect($admin)->not->toBeNull()
        ->and($admin->name)->toBe('Administrator')
        ->and($admin->role)->toBe('admin')
        ->and(Hash::check('admin123', $admin->password))->toBeTrue();

    expect($user)->not->toBeNull()
        ->and($user->name)->toBe('Staf Keuangan')
        ->and($user->role)->toBe('user')
        ->and(Hash::check('user123', $user->password))->toBeTrue();
});
