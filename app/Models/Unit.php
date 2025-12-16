<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Unit extends Model
{
    protected $connection = 'gate';
    protected $table = 'ms_unit';
    protected $primaryKey = 'kodeunit';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kodeunit',
        'namaunit',
        'namasingkat',
        'kodeunitparent',
        'level',
        'isakad',
        'infoleft',
        'inforight'
    ];

    /**
     * Get list fakultas (level = 1)
     * Only academic units (isakad = -1)
     * Exclude universitas (4302100000)
     */
    public static function a_fakultasSia()
    {
        return DB::connection('gate')
            ->table('ms_unit')
            ->where('level', 1)
            ->where('isakad', -1) // Only academic units
            ->where('kodeunit', '!=', '4302100000') // Exclude universitas
            ->orderBy('namaunit')
            ->get();
    }

    /**
     * Get list prodi (level = 2)
     * Only academic units (isakad = -1)
     */
    public static function a_prodiSia()
    {
        return DB::connection('gate')
            ->table('ms_unit')
            ->where('level', 2)
            ->where('isakad', -1) // Only academic units
            ->orderBy('namaunit')
            ->get();
    }

    /**
     * Get unit by kodeunit
     */
    public static function getByKode($kodeunit)
    {
        return DB::connection('gate')
            ->table('ms_unit')
            ->where('kodeunit', $kodeunit)
            ->first();
    }
}
