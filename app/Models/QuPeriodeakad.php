<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class QuPeriodeakad extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.qu_periodeakad';
    protected $primaryKey = 'idperiode';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'idperiode',
        'namaperiode',
    ];

    public static function getAllData()
    {
        return DB::connection('simmutu')
            ->table('mutu.qu_periodeakad')
            ->select('*')
            ->orderBy('idperiode', 'desc')
            ->get();
    }

    public static function tarikPeriodeKue()
    {
        try {
            // Query data dari database SIAKAD (siakad_fix2025)
            $sql = "SELECT periode, akademik.f_namaperiode(periode) as namaperiode 
                    FROM akademik.ak_hasilquizbysession 
                    GROUP BY periode 
                    ORDER BY periode";

            $sourceData = DB::connection('siakad')->select($sql);

            $inserted = 0;
            $updated = 0;
            $total = count($sourceData);

            foreach ($sourceData as $row) {
                // Cek apakah data sudah ada di database legacy (mutu)
                $exists = DB::connection('simmutu')
                    ->table('mutu.qu_periodeakad')
                    ->where('idperiode', $row->periode)
                    ->exists();

                if ($exists) {
                    // Update data yang sudah ada
                    DB::connection('simmutu')
                        ->table('mutu.qu_periodeakad')
                        ->where('idperiode', $row->periode)
                        ->update([
                            'namaperiode' => $row->namaperiode,
                        ]);
                    $updated++;
                } else {
                    // Insert data baru
                    DB::connection('simmutu')
                        ->table('mutu.qu_periodeakad')
                        ->insert([
                            'idperiode' => $row->periode,
                            'namaperiode' => $row->namaperiode,
                        ]);
                    $inserted++;
                }
            }

            return [
                'total' => $total,
                'inserted' => $inserted,
                'updated' => $updated,
            ];
        } catch (\Exception $e) {
            throw new \Exception('Gagal menarik data dari sistem akademik: ' . $e->getMessage());
        }
    }
}


