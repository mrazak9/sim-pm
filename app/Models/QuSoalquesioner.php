<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class QuSoalquesioner extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.qu_soalquesioner';
    protected $primaryKey = 'idsoal';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'idsoal',
        'soal',
        'idperiode',
        'idjenissoal',
        'status',
    ];

    public function periode()
    {
        return $this->belongsTo(QuPeriodeakad::class, 'idperiode', 'idperiode');
    }

    public function jenisSoal()
    {
        return $this->belongsTo(QuJenisSoalAkad::class, 'idjenissoal', 'idjenissoal');
    }

    public static function getFilteredData($filters = [], $page = 1, $perPage = 20, $sortBy = 'idsoal', $sortDir = 'desc')
    {
        $query = DB::connection('simmutu')
            ->table('mutu.qu_soalquesioner as qs')
            ->leftJoin('mutu.qu_periodeakad as qp', 'qs.idperiode', '=', 'qp.idperiode')
            ->leftJoin('mutu.qu_jenissoalakad as qj', 'qs.idjenissoal', '=', 'qj.idjenissoal')
            ->select(
                'qs.idsoal',
                'qs.soal',
                'qs.idperiode',
                'qp.namaperiode',
                'qs.idjenissoal',
                'qj.namajenissoal',
                'qs.status'
            );

        // Apply filters
        if (!empty($filters['idperiode'])) {
            $query->where('qs.idperiode', $filters['idperiode']);
        }

        if (!empty($filters['idjenissoal'])) {
            $query->where('qs.idjenissoal', $filters['idjenissoal']);
        }

        if (!empty($filters['search'])) {
            $query->where('qs.soal', 'ILIKE', '%' . $filters['search'] . '%');
        }

        // Get total count
        $total = $query->count();

        // Apply sorting
        $query->orderBy($sortBy, $sortDir);

        // Apply pagination
        $offset = ($page - 1) * $perPage;
        $data = $query->offset($offset)->limit($perPage)->get();

        return [
            'data' => $data,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
        ];
    }

    public static function tarikSoalKue($idperiode, $idjenissoal = null)
    {
        try {
            if (empty($idperiode)) {
                throw new \Exception('Periode harus dipilih terlebih dahulu');
            }

            // Query data dari database SIAKAD
            $sql = "SELECT idsoal, soal, periode, idjenissoal, status 
                    FROM akademik.ms_soalquiz 
                    WHERE periode = ?";

            $params = [$idperiode];

            if (!empty($idjenissoal)) {
                $sql .= " AND idjenissoal = ?";
                $params[] = $idjenissoal;
            }

            $sourceData = DB::connection('siakad')->select($sql, $params);

            $inserted = 0;
            $updated = 0;
            $total = count($sourceData);

            foreach ($sourceData as $row) {
                // Cek apakah data sudah ada
                $exists = DB::connection('simmutu')
                    ->table('mutu.qu_soalquesioner')
                    ->where('idsoal', $row->idsoal)
                    ->exists();

                if ($exists) {
                    // Update data yang sudah ada
                    DB::connection('simmutu')
                        ->table('mutu.qu_soalquesioner')
                        ->where('idsoal', $row->idsoal)
                        ->update([
                            'soal' => $row->soal,
                            'idperiode' => $row->periode,
                            'idjenissoal' => $row->idjenissoal,
                            'status' => $row->status,
                        ]);
                    $updated++;
                } else {
                    // Insert data baru
                    DB::connection('simmutu')
                        ->table('mutu.qu_soalquesioner')
                        ->insert([
                            'idsoal' => $row->idsoal,
                            'soal' => $row->soal,
                            'idperiode' => $row->periode,
                            'idjenissoal' => $row->idjenissoal,
                            'status' => $row->status,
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


