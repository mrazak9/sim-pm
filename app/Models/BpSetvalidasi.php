<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class BpSetvalidasi extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.bp_setvalidasi';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'periodebanpt',
        'kodejenisbuku',
        'kodeakses',
        'koderole',
        'kodevalidasi',
        'urutan',
    ];

    public static function getListData($periodebanpt, $kodejenisbuku, $kodeakses)
    {
        return DB::connection('simmutu')
            ->table('mutu.bp_setvalidasi as p')
            ->leftJoin('gate.sc_role as r', 'r.koderole', '=', 'p.koderole')
            ->leftJoin('mutu.lv_validasi as v', 'v.kodevalidasi', '=', 'p.kodevalidasi')
            ->select([
                'p.periodebanpt',
                'p.kodejenisbuku',
                'p.kodeakses',
                'p.koderole',
                'r.namarole',
                'p.kodevalidasi',
                'v.namavalidasi',
                'v.color',
                'p.urutan',
            ])
            ->where('p.periodebanpt', $periodebanpt)
            ->where('p.kodejenisbuku', $kodejenisbuku)
            ->where('p.kodeakses', $kodeakses)
            ->orderBy('p.urutan', 'asc')
            ->orderBy('p.koderole', 'asc')
            ->orderBy('p.kodevalidasi', 'asc')
            ->get();
    }

    public static function getRoleBorang($periodebanpt, $kodejenisbuku, $kodeakses)
    {
        // Get roles from bp_sethakakses for specific periode+jenisbuku+akses
        return DB::connection('simmutu')
            ->table('mutu.bp_sethakakses as s')
            ->leftJoin('gate.sc_role as r', 'r.koderole', '=', 's.koderole')
            ->select('s.koderole', 'r.namarole')
            ->where('s.periodebanpt', $periodebanpt)
            ->where('s.kodejenisbuku', $kodejenisbuku)
            ->where('s.kodeakses', $kodeakses)
            ->orderBy('s.koderole', 'asc')
            ->get();
    }

    public static function getValidasiByAkses($kodeakses)
    {
        // Get validasi types that match the kodeakses
        return DB::connection('simmutu')
            ->table('mutu.lv_validasi')
            ->select('kodevalidasi', 'namavalidasi', 'color')
            ->where('kodeakses', $kodeakses)
            ->where('status', 'Y')
            ->orderBy('kodevalidasi', 'asc')
            ->get();
    }

    public static function getUrutanData($periodebanpt, $kodejenisbuku, $kodeakses)
    {
        // Get unique roles with their urutan for batch update
        return DB::connection('simmutu')
            ->table('mutu.bp_setvalidasi as p')
            ->leftJoin('gate.sc_role as r', 'r.koderole', '=', 'p.koderole')
            ->select('p.koderole', 'r.namarole', DB::raw('MIN(p.urutan) as urutan'))
            ->where('p.periodebanpt', $periodebanpt)
            ->where('p.kodejenisbuku', $kodejenisbuku)
            ->where('p.kodeakses', $kodeakses)
            ->groupBy('p.koderole', 'r.namarole')
            ->orderBy('urutan', 'asc')
            ->orderBy('p.koderole', 'asc')
            ->get();
    }

    public static function updateUrutan($periodebanpt, $kodejenisbuku, $kodeakses, $urutanData)
    {
        DB::connection('simmutu')->beginTransaction();

        try {
            foreach ($urutanData as $koderole => $urutan) {
                DB::connection('simmutu')
                    ->table('mutu.bp_setvalidasi')
                    ->where('periodebanpt', $periodebanpt)
                    ->where('kodejenisbuku', $kodejenisbuku)
                    ->where('kodeakses', $kodeakses)
                    ->where('koderole', $koderole)
                    ->update(['urutan' => $urutan]);
            }

            DB::connection('simmutu')->commit();
            return true;
        } catch (\Exception $e) {
            DB::connection('simmutu')->rollBack();
            throw $e;
        }
    }
}


