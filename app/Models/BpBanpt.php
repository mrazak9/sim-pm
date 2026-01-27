<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class BpBanpt extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.bp_banpt';
    protected $primaryKey = 'kodebanpt';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kodebanpt',
        'program',
        'namabanpt',
        'edisi',
        'kodelevel',
        'isaktif',
        'keterangan',
        'kodejenisbuku',
        'jenisedisi',
    ];

    protected $casts = [
        'edisi' => 'date',
    ];

    public static function listQueryBANPT()
    {
        return DB::connection('simmutu')
            ->table('mutu.bp_banpt as a')
            ->leftJoin('mutu.bp_levelakses as b', 'a.kodelevel', '=', 'b.kodelevel')
            ->leftJoin('mutu.bp_jenisbuku as c', 'a.kodejenisbuku', '=', 'c.kodejenisbuku')
            ->select([
                'a.kodebanpt',
                'a.namabanpt',
                'a.edisi',
                'a.program',
                'b.namalevelakses',
                'c.jenisbuku as namajenisbuku',
                'a.jenisedisi',
                'a.isaktif',
                'a.keterangan',
            ])
            ->orderBy('a.kodebanpt', 'desc');
    }

    public static function getPagerData($page = 1, $perPage = 10, $search = '')
    {
        $query = self::listQueryBANPT();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('a.kodebanpt', 'like', "%{$search}%")
                    ->orWhere('a.namabanpt', 'like', "%{$search}%")
                    ->orWhere('a.program', 'like', "%{$search}%")
                    ->orWhere('b.namalevelakses', 'like', "%{$search}%")
                    ->orWhere('c.jenisbuku', 'like', "%{$search}%")
                    ->orWhere('a.jenisedisi', 'like', "%{$search}%");
            });
        }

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


