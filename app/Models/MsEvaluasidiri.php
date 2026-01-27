<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class MsEvaluasidiri extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.ms_evaluasidiri';
    protected $primaryKey = ['kodekomp', 'kodebanpt'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'kodekomp',
        'kodebanpt',
        'parentkodekomp',
        'note',
        'namakomponen',
        'level',
        'isaktif',
    ];

    public static function listQueryEvaluasiDiri($kodebanpt = null)
    {
        $query = DB::connection('simmutu')
            ->table('mutu.ms_evaluasidiri as e')
            ->select([
                'e.kodekomp',
                'e.kodebanpt',
                'e.parentkodekomp',
                'e.note',
                'e.namakomponen',
                'e.level',
                'e.isaktif',
            ])
            // Sorting berdasarkan level dan kodekomp
            ->orderBy('e.level', 'asc')
            ->orderBy('e.kodekomp', 'asc');

        if ($kodebanpt) {
            $query->where('e.kodebanpt', $kodebanpt);
        }

        return $query;
    }

    public static function getPagerData($page = 1, $perPage = 10, $search = '', $kodebanpt = null)
    {
        $query = self::listQueryEvaluasiDiri($kodebanpt);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('e.kodekomp', 'like', "%{$search}%")
                    ->orWhere('e.namakomponen', 'like', "%{$search}%")
                    ->orWhere('e.note', 'like', "%{$search}%");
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

    public static function getLastEdisiEvaluasiDiri()
    {
        return DB::connection('simmutu')
            ->table('mutu.ms_evaluasidiri')
            ->where('isaktif', '1')
            ->orderBy('kodebanpt', 'desc')
            ->value('kodebanpt');
    }

    public static function getEdisiList()
    {
        return DB::connection('simmutu')
            ->table('mutu.ms_evaluasidiri')
            ->select('kodebanpt')
            ->distinct()
            ->orderBy('kodebanpt', 'desc')
            ->get();
    }
}


