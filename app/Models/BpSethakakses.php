<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class BpSethakakses extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.bp_sethakakses';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'periodebanpt',
        'kodejenisbuku',
        'kodeakses',
        'koderole',
    ];

    public static function getHakAkses($periodebanpt)
    {
        return DB::connection('simmutu')
            ->table('mutu.bp_sethakakses')
            ->where('periodebanpt', $periodebanpt)
            ->get();
    }

    public static function getLastPeriodeBANPT()
    {
        return DB::connection('simmutu')
            ->table('mutu.bp_periodebanpt')
            ->where('isaktif', 'Y')
            ->orderBy('periodebanpt', 'desc')
            ->first();
    }

    public static function getPeriodeList()
    {
        return DB::connection('simmutu')
            ->table('mutu.bp_periodebanpt')
            ->select('periodebanpt', 'namaperiodebanpt')
            ->where('isaktif', 'Y')
            ->orderBy('periodebanpt', 'desc')
            ->get();
    }

    public static function getJenisBukuList()
    {
        return DB::connection('simmutu')
            ->table('mutu.bp_jenisbuku as b')
            ->leftJoin('mutu.bp_banpt as p', 'p.kodejenisbuku', '=', 'b.kodejenisbuku')
            ->select('b.kodejenisbuku', 'b.jenisbuku as namajenisbuku')
            ->groupBy('b.kodejenisbuku', 'b.jenisbuku')
            ->orderBy('b.kodejenisbuku', 'asc')
            ->get();
    }

    public static function getRoleGate()
    {
        // Get roles from gate.sc_menurole (sistem GATE eksternal)
        return DB::connection('simmutu')
            ->table('gate.sc_menurole as r')
            ->leftJoin('gate.sc_menu as m', 'm.idmenu', '=', 'r.idmenu')
            ->leftJoin('gate.sc_role as s', 's.koderole', '=', 'r.koderole')
            ->select('r.koderole', 's.namarole')
            ->where('m.namafile', 'list_borangbanpt')
            ->where('r.koderole', '<>', 'admin_role')
            ->orderBy('r.koderole', 'asc')
            ->get();
    }

    public static function saveHakAkses($periodebanpt, $data)
    {
        DB::connection('simmutu')->beginTransaction();

        try {
            // Get existing data
            $existing = DB::connection('simmutu')
                ->table('mutu.bp_sethakakses')
                ->where('periodebanpt', $periodebanpt)
                ->get();

            // Build new data array
            $newData = [];

            // Process Pengisi (P)
            if (!empty($data['pengisi'])) {
                foreach ($data['pengisi'] as $item) {
                    $parts = explode('|', $item);
                    if (count($parts) === 2) {
                        $newData[] = [
                            'periodebanpt' => $periodebanpt,
                            'kodejenisbuku' => $parts[0],
                            'kodeakses' => 'P',
                            'koderole' => $parts[1],
                        ];
                    }
                }
            }

            // Process Finalisasi (F)
            if (!empty($data['finalisasi'])) {
                foreach ($data['finalisasi'] as $item) {
                    $parts = explode('|', $item);
                    if (count($parts) === 2) {
                        $newData[] = [
                            'periodebanpt' => $periodebanpt,
                            'kodejenisbuku' => $parts[0],
                            'kodeakses' => 'F',
                            'koderole' => $parts[1],
                        ];
                    }
                }
            }

            // Process Validasi (V)
            if (!empty($data['validasi'])) {
                foreach ($data['validasi'] as $item) {
                    $parts = explode('|', $item);
                    if (count($parts) === 2) {
                        $newData[] = [
                            'periodebanpt' => $periodebanpt,
                            'kodejenisbuku' => $parts[0],
                            'kodeakses' => 'V',
                            'koderole' => $parts[1],
                        ];
                    }
                }
            }

            // Find items to delete (exist in DB but not in new data)
            foreach ($existing as $existingItem) {
                $found = false;
                foreach ($newData as $newItem) {
                    if (
                        $existingItem->kodejenisbuku === $newItem['kodejenisbuku'] &&
                        $existingItem->kodeakses === $newItem['kodeakses'] &&
                        $existingItem->koderole === $newItem['koderole']
                    ) {
                        $found = true;
                        break;
                    }
                }

                // Only delete if not found in new data and not referenced
                if (!$found) {
                    // Check if referenced by bp_setvalidasi
                    $isReferenced = DB::connection('simmutu')
                        ->table('mutu.bp_setvalidasi')
                        ->where('periodebanpt', $existingItem->periodebanpt)
                        ->where('kodejenisbuku', $existingItem->kodejenisbuku)
                        ->where('kodeakses', $existingItem->kodeakses)
                        ->where('koderole', $existingItem->koderole)
                        ->exists();

                    if (!$isReferenced) {
                        DB::connection('simmutu')
                            ->table('mutu.bp_sethakakses')
                            ->where('periodebanpt', $existingItem->periodebanpt)
                            ->where('kodejenisbuku', $existingItem->kodejenisbuku)
                            ->where('kodeakses', $existingItem->kodeakses)
                            ->where('koderole', $existingItem->koderole)
                            ->delete();
                    }
                }
            }

            // Find items to insert (in new data but not in DB)
            foreach ($newData as $newItem) {
                $found = false;
                foreach ($existing as $existingItem) {
                    if (
                        $existingItem->kodejenisbuku === $newItem['kodejenisbuku'] &&
                        $existingItem->kodeakses === $newItem['kodeakses'] &&
                        $existingItem->koderole === $newItem['koderole']
                    ) {
                        $found = true;
                        break;
                    }
                }

                if (!$found) {
                    DB::connection('simmutu')
                        ->table('mutu.bp_sethakakses')
                        ->insert($newItem);
                }
            }

            DB::connection('simmutu')->commit();
            return true;
        } catch (\Exception $e) {
            DB::connection('simmutu')->rollBack();
            throw $e;
        }
    }
}


