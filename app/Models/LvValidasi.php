<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class LvValidasi extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.lv_validasi';
    protected $primaryKey = 'kodevalidasi';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kodevalidasi',
        'namavalidasi',
        'color',
        'status',
        'kodeakses',
        'keterangan',
    ];

    public static function getPagerData($page = 1, $perPage = 10, $search = '')
    {
        $query = DB::connection('simmutu')
            ->table('mutu.lv_validasi')
            ->select('*');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('kodevalidasi', 'like', "%{$search}%")
                    ->orWhere('namavalidasi', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        $query->orderBy('kodevalidasi', 'asc');

        $total = $query->count();
        $data = $query->skip(($page - 1) * $perPage)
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


