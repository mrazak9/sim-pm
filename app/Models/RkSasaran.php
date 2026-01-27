<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RkSasaran extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.rk_sasaran';
    protected $primaryKey = 'kodesasaran';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kodesasaran',
        'namasasaran',
        'namarenstra',
    ];

    /**
     * Get the rencana strategis that owns the sasaran
     */
    public function renstra()
    {
        return $this->belongsTo(RkProgramRenstra::class, 'namarenstra', 'namarenstra');
    }
}

