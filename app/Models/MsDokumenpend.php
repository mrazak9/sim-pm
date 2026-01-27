<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class MsDokumenpend extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.ms_dokumenpend';
    protected $primaryKey = ['kodedokumenpend', 'kodebanpt', 'nobutir'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'kodedokumenpend',
        'kodebanpt',
        'nobutir',
        'keterangan',
    ];

    public static function listQueryDokumenPend($kodebanpt = null)
    {
        $query = DB::connection('simmutu')
            ->table('mutu.ms_dokumenpend as d')
            ->leftJoin('mutu.bp_butirbanpt as b', function ($join) {
                $join->on('d.nobutir', '=', 'b.nobutir')
                    ->on('d.kodebanpt', '=', 'b.kodebanpt');
            })
            ->select([
                'd.kodedokumenpend',
                'd.kodebanpt',
                'd.nobutir',
                'd.keterangan',
                'b.butirbanpt',
            ])
            ->orderBy('d.kodedokumenpend');

        if ($kodebanpt) {
            $query->where('d.kodebanpt', $kodebanpt);
        }

        return $query;
    }

    public static function getPagerData($page = 1, $perPage = 10, $search = '', $kodebanpt = null)
    {
        $query = self::listQueryDokumenPend($kodebanpt);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('d.kodedokumenpend', 'like', "%{$search}%")
                    ->orWhere('d.keterangan', 'like', "%{$search}%")
                    ->orWhere('d.nobutir', 'like', "%{$search}%")
                    ->orWhere('b.butirbanpt', 'like', "%{$search}%");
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


