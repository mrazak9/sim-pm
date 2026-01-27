<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SmButirspmi extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.sm_butirspmi';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'nobutirspmi',
        'kodespmi',
        'parentnobutirspmi',
        'level',
        'butirspmi',
        'bobot',
        'sumberdata',
        'aspeknilai',
        'rumus',
        'islabel',
        'keterangan',
    ];

    public static function listQueryButirPenilaian()
    {
        return DB::connection('simmutu')
            ->table('mutu.sm_butirspmi as sb')
            ->leftJoin('mutu.sm_spmi as s', 'sb.kodespmi', '=', 's.kodespmi')
            ->select([
                'sb.nobutirspmi',
                'sb.kodespmi',
                'sb.parentnobutirspmi',
                'sb.level',
                'sb.butirspmi',
                'sb.bobot',
                'sb.aspeknilai',
                'sb.sumberdata',
                'sb.rumus',
                'sb.islabel',
                'sb.keterangan',
                's.namaspmi',
            ])
            ->orderBy('sb.nobutirspmi', 'asc');
    }

    public static function getPagerData($page = 1, $perPage = 10, $search = '', $kodespmi = '')
    {
        $query = self::listQueryButirPenilaian();

        if (!empty($kodespmi)) {
            $query->where('sb.kodespmi', $kodespmi);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('sb.nobutirspmi', 'like', "%{$search}%")
                    ->orWhere('sb.butirspmi', 'like', "%{$search}%")
                    ->orWhere('sb.aspeknilai', 'like', "%{$search}%");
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

    public static function getLastEdisiPenilaian()
    {
        return DB::connection('simmutu')
            ->table('mutu.sm_spmi')
            ->where('isaktif', 'Y')
            ->orderBy('kodespmi', 'desc')
            ->first();
    }

    public static function getEdisiList()
    {
        return DB::connection('simmutu')
            ->table('mutu.sm_spmi')
            ->select('kodespmi', 'namaspmi')
            ->where('isaktif', 'Y')
            ->orderBy('kodespmi', 'desc')
            ->get();
    }

    public static function getNextNoButir($kodespmi, $parentNoButir = null)
    {
        $query = DB::connection('simmutu')
            ->table('mutu.sm_butirspmi')
            ->where('kodespmi', $kodespmi);

        if ($parentNoButir) {
            $query->where('parentnobutirspmi', $parentNoButir);
        } else {
            $query->whereNull('parentnobutirspmi');
        }

        $lastButir = $query->orderBy('nobutirspmi', 'desc')->first();

        if (!$lastButir) {
            return $parentNoButir ? $parentNoButir . '.1' : '1';
        }

        $parts = explode('.', $lastButir->nobutirspmi);
        $lastNumber = (int) end($parts);
        $parts[count($parts) - 1] = $lastNumber + 1;

        return implode('.', $parts);
    }
}


