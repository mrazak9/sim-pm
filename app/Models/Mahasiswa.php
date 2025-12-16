<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Mahasiswa extends Model
{
    /**
     * Get student body data from mutu.db_studentbody
     */
    public static function studentBody()
    {
        return DB::connection('mutu')
            ->table('db_studentbody')
            ->select('periode', 'count')
            ->orderBy('periode', 'desc')
            ->get();
    }

    /**
     * Get mahasiswa by province from mutu.db_mhsasal
     */
    public static function mhsAsal()
    {
        return DB::connection('mutu')
            ->table('db_mhsasal')
            ->select('namapropinsi', 'count', 'periode')
            ->orderBy('periode', 'desc')
            ->orderBy('count', 'desc')
            ->get();
    }

    /**
     * Get mahasiswa baru per fakultas from mutu.db_mabafak
     */
    public static function mabafak()
    {
        return DB::connection('mutu')
            ->table('db_mabafak as maba')
            ->join('gate.ms_unit as unit', 'maba.kodeunitparent', '=', 'unit.kodeunit')
            ->select(
                'maba.periodemasuk',
                'maba.kodeunitparent',
                'unit.namaunit',
                'unit.namasingkat',
                'maba.jumlah'
            )
            ->orderBy('maba.periodemasuk', 'desc')
            ->orderBy('maba.jumlah', 'desc')
            ->get();
    }

    /**
     * Get mahasiswa baru per prodi from mutu.db_mabaprodi
     */
    public static function mabaprodi()
    {
        return DB::connection('mutu')
            ->table('db_mabaprodi as maba')
            ->join('gate.ms_unit as unit', 'maba.kodeunit', '=', 'unit.kodeunit')
            ->select(
                'maba.periodemasuk',
                'maba.kodeunit',
                'unit.namaunit',
                'unit.namasingkat',
                'maba.jumlah'
            )
            ->orderBy('maba.periodemasuk', 'desc')
            ->orderBy('maba.jumlah', 'desc')
            ->get();
    }

    /**
     * Get lulusan per fakultas from mutu.db_lulusan
     */
    public static function lulusan()
    {
        return DB::connection('mutu')
            ->table('db_lulusan as lulus')
            ->join('gate.ms_unit as unit', 'lulus.kodeunitparent', '=', 'unit.kodeunit')
            ->select(
                'lulus.periode',
                'lulus.kodeunitparent',
                'unit.namaunit',
                'unit.namasingkat',
                'lulus.jumlah'
            )
            ->orderBy('lulus.periode', 'desc')
            ->orderBy('lulus.jumlah', 'desc')
            ->get();
    }

    /**
     * Get lulusan per prodi from mutu.db_lulusanprodi
     */
    public static function lulusanprodi()
    {
        return DB::connection('mutu')
            ->table('db_lulusanprodi as lulus')
            ->join('gate.ms_unit as unit', 'lulus.kodeunit', '=', 'unit.kodeunit')
            ->select(
                'lulus.periode',
                'lulus.kodeunit',
                'unit.namaunit',
                'unit.namasingkat',
                'lulus.jumlah'
            )
            ->orderBy('lulus.periode', 'desc')
            ->orderBy('lulus.jumlah', 'desc')
            ->get();
    }
}
