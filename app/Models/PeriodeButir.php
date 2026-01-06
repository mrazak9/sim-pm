<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PeriodeButir extends Model
{
    protected $table = 'periode_butirs';

    protected $fillable = [
        'periode_akreditasi_id',
        'butir_akreditasi_id',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
    ];

    /**
     * Relationships
     */
    public function periodeAkreditasi(): BelongsTo
    {
        return $this->belongsTo(PeriodeAkreditasi::class);
    }

    public function butirAkreditasi(): BelongsTo
    {
        return $this->belongsTo(ButirAkreditasi::class);
    }
}
