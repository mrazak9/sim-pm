<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RkProgram extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.rk_program';
    protected $primaryKey = 'kodeprogram';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kodeprogram',
        'namaprogram',
        'kodesasaran',
        'koderenstra',
    ];

    /**
     * Get the rencana strategis
     */
    public function renstra()
    {
        return $this->belongsTo(RkProgramRenstra::class, 'koderenstra', 'id');
    }

    /**
     * Get the sasaran kerja
     */
    public function sasaran()
    {
        return $this->belongsTo(RkSasaran::class, 'kodesasaran', 'kodesasaran');
    }
}

