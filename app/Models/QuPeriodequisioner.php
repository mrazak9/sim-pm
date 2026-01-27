<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class QuPeriodequisioner extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.qu_periodequisioner';
    protected $primaryKey = 'periodequisioner';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'periodequisioner',
        'namaperiodequisioner',
        'tglawal',
        'tglakhir',
        'isaktif',
    ];

    public static function getFilteredData($filters = [], $page = 1, $perPage = 20, $sortBy = 'periodequisioner', $sortDir = 'asc')
    {
        $query = DB::connection('simmutu')
            ->table('mutu.qu_periodequisioner');

        // Apply search filter
        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('periodequisioner', 'ILIKE', '%' . $filters['search'] . '%')
                    ->orWhere('namaperiodequisioner', 'ILIKE', '%' . $filters['search'] . '%');
            });
        }

        // Apply status filter
        if (isset($filters['isaktif']) && $filters['isaktif'] !== '') {
            $query->where('isaktif', $filters['isaktif']);
        }

        // Apply date range filter
        if (!empty($filters['tglawal_from'])) {
            $query->where('tglawal', '>=', $filters['tglawal_from']);
        }
        if (!empty($filters['tglawal_to'])) {
            $query->where('tglawal', '<=', $filters['tglawal_to']);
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

    public static function findByKode($periodequisioner)
    {
        return DB::connection('simmutu')
            ->table('mutu.qu_periodequisioner')
            ->where('periodequisioner', $periodequisioner)
            ->first();
    }

    public static function createData($data)
    {
        return DB::connection('simmutu')
            ->table('mutu.qu_periodequisioner')
            ->insert($data);
    }

    public static function updateData($periodequisioner, $data)
    {
        return DB::connection('simmutu')
            ->table('mutu.qu_periodequisioner')
            ->where('periodequisioner', $periodequisioner)
            ->update($data);
    }

    public static function deleteData($periodequisioner)
    {
        return DB::connection('simmutu')
            ->table('mutu.qu_periodequisioner')
            ->where('periodequisioner', $periodequisioner)
            ->delete();
    }

    public static function checkKodeExists($periodequisioner, $excludeKode = null)
    {
        $query = DB::connection('simmutu')
            ->table('mutu.qu_periodequisioner')
            ->where('periodequisioner', $periodequisioner);

        if ($excludeKode) {
            $query->where('periodequisioner', '!=', $excludeKode);
        }

        return $query->exists();
    }
}


