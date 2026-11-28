<?php

namespace App\Models;

use Database\Factories\SpmDocumentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpmDocument extends Model
{
    /** @use HasFactory<SpmDocumentFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'jenis_surat',
        'ukuran_kertas',
        'judul_ringkas',
        'data_surat_1',
        'data_surat_2',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data_surat_1' => 'array',
            'data_surat_2' => 'array',
        ];
    }

    /**
     * Get the user that owns the SPM document.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
