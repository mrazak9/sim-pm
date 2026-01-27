<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SmPeriode extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'sm_periode';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'periode',
        'periodeawal',
        'periodeakhir',
    ];

    public static function getPagerData($page = 1, $perPage = 10, $search = '')
    {
        $query = self::query();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('periode', 'like', "%{$search}%");
            });
        }

        $total = $query->count();
        $data = $query->orderBy('id', 'desc')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        return [
            'data' => $data,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
        ];
    }
}

