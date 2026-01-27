<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScModul extends Model
{
    protected $connection = 'simmutu'; // Gunakan koneksi legacy database
    protected $table = 'gate.sc_modul';
    protected $primaryKey = 'kodemodul';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kodemodul',
        'namamodul',
        't_updateuser',
        't_updateip',
        't_updatetime',
        't_updateact',
    ];

    /**
     * Scope untuk modul aktif
     */
    public function scopeActive($query)
    {
        return $query;
    }

    /**
     * Scope untuk ordering berdasarkan nama modul
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('namamodul');
    }
}

