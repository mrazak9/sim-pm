<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class QuQuisioner extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.qu_quisioner';
    protected $primaryKey = 'kodequisioner';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kodequisioner',
        'namaquisioner',
        'isaktif',
    ];

    public static function getAllData($sortBy = 'kodequisioner', $sortDir = 'asc')
    {
        return DB::connection('simmutu')
            ->table('mutu.qu_quisioner')
            ->orderBy($sortBy, $sortDir)
            ->get();
    }

    public static function getFilteredData($filters = [], $page = 1, $perPage = 20, $sortBy = 'kodequisioner', $sortDir = 'asc')
    {
        $query = DB::connection('simmutu')
            ->table('mutu.qu_quisioner');

        // Apply search filter
        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('kodequisioner', 'ILIKE', '%' . $filters['search'] . '%')
                    ->orWhere('namaquisioner', 'ILIKE', '%' . $filters['search'] . '%');
            });
        }

        // Apply status filter
        if (isset($filters['isaktif']) && $filters['isaktif'] !== '') {
            $query->where('isaktif', $filters['isaktif']);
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

    public static function findByKode($kodequisioner)
    {
        return DB::connection('simmutu')
            ->table('mutu.qu_quisioner')
            ->where('kodequisioner', $kodequisioner)
            ->first();
    }

    public static function createData($data)
    {
        return DB::connection('simmutu')
            ->table('mutu.qu_quisioner')
            ->insert($data);
    }

    public static function updateData($kodequisioner, $data)
    {
        return DB::connection('simmutu')
            ->table('mutu.qu_quisioner')
            ->where('kodequisioner', $kodequisioner)
            ->update($data);
    }

    public static function deleteData($kodequisioner)
    {
        return DB::connection('simmutu')
            ->table('mutu.qu_quisioner')
            ->where('kodequisioner', $kodequisioner)
            ->delete();
    }

    public static function checkKodeExists($kodequisioner, $excludeKode = null)
    {
        $query = DB::connection('simmutu')
            ->table('mutu.qu_quisioner')
            ->where('kodequisioner', $kodequisioner);

        if ($excludeKode) {
            $query->where('kodequisioner', '!=', $excludeKode);
        }

        return $query->exists();
    }
}


