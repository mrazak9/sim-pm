<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SmSpmi extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.sm_spmi';
    protected $primaryKey = 'kodespmi';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kodespmi',
        'kodebanpt',
        'namaspmi',
        'isaktif',
    ];

    public static function listQueryEdisiPenilaian()
    {
        return DB::connection('simmutu')
            ->table('mutu.sm_spmi as s')
            ->leftJoin('mutu.bp_banpt as b', 's.kodebanpt', '=', 'b.kodebanpt')
            ->select([
                's.kodespmi',
                's.namaspmi',
                's.kodebanpt',
                'b.namabanpt as nama_edisi_banpt',
                'b.edisi as tanggal_edisi',
                's.isaktif',
            ])
            ->orderBy('s.kodespmi', 'asc');
    }

    public static function getPagerData($page = 1, $perPage = 10, $search = '')
    {
        $query = self::listQueryEdisiPenilaian();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('s.kodespmi', 'like', "%{$search}%")
                    ->orWhere('s.namaspmi', 'like', "%{$search}%")
                    ->orWhere('b.namabanpt', 'like', "%{$search}%");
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

    public static function getBanptList()
    {
        return DB::connection('simmutu')
            ->table('mutu.bp_banpt')
            ->select('kodebanpt', 'namabanpt', 'edisi')
            ->where('isaktif', 'Y')
            ->orderBy('edisi', 'desc')
            ->get();
    }
}


