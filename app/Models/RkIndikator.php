<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RkIndikator extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.rk_indikator';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'nourut',
        'noik',
        'namaik',
        'kategori',
        'ukuran',
        'univ',
        'fakultas',
        'prodi',
        'btik',
        'bap',
        'sdm',
        'kodeprogram',
        'noiku',
        'namaiku',
        'kinerja',
        'target',
        'periode',
        'kodeunit',
        'sumberdata',
        'jenis',
    ];

    protected $casts = [
        'univ' => 'boolean',
        'fakultas' => 'boolean',
        'prodi' => 'boolean',
        'btik' => 'boolean',
        'bap' => 'boolean',
        'sdm' => 'boolean',
    ];

    /**
     * Get the program
     */
    public function program()
    {
        return $this->belongsTo(RkProgram::class, 'kodeprogram', 'kodeprogram');
    }
}

