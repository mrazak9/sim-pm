<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class BpButirbanpt extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.bp_butirbanpt';
    protected $primaryKey = ['nobutir', 'kodebanpt'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'nobutir',
        'kodebanpt',
        'parentnobutir',
        'level',
        'butirbanpt',
        'uraian',
        'sumberdata',
        'tipejwbn',
        'ismenu',
        'islampiran',
        'keterangan',
        'satuan',
        'nourut',
    ];

    // Override untuk composite key
    protected function setKeysForSaveQuery($query)
    {
        $keys = $this->getKeyName();
        if (!is_array($keys)) {
            return parent::setKeysForSaveQuery($query);
        }

        foreach ($keys as $keyName) {
            $query->where($keyName, '=', $this->getKeyForSaveQuery($keyName));
        }

        return $query;
    }

    protected function getKeyForSaveQuery($keyName = null)
    {
        if (is_null($keyName)) {
            $keyName = $this->getKeyName();
        }

        if (isset($this->original[$keyName])) {
            return $this->original[$keyName];
        }

        return $this->getAttribute($keyName);
    }

    public static function listQueryButirBANPT($kodebanpt = null)
    {
        $query = DB::connection('simmutu')
            ->table('mutu.bp_butirbanpt as a')
            ->select([
                'a.nobutir',
                'a.kodebanpt',
                'a.parentnobutir',
                'a.level',
                'a.butirbanpt',
                'a.uraian',
                'a.sumberdata',
                'a.tipejwbn',
                'a.ismenu',
                'a.islampiran',
                'a.keterangan',
                'a.satuan',
                'a.nourut',
            ])
            ->orderBy('a.nourut', 'asc')
            ->orderBy('a.nobutir', 'asc');

        if ($kodebanpt) {
            $query->where('a.kodebanpt', $kodebanpt);
        }

        return $query;
    }

    public static function getPagerData($page = 1, $perPage = 10, $search = '', $kodebanpt = null)
    {
        $query = self::listQueryButirBANPT($kodebanpt);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('a.nobutir', 'like', "%{$search}%")
                    ->orWhere('a.butirbanpt', 'like', "%{$search}%")
                    ->orWhere('a.sumberdata', 'like', "%{$search}%");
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

    public static function getLatestKodebanpt()
    {
        return DB::connection('simmutu')
            ->table('mutu.bp_banpt')
            ->where('isaktif', 'Y')
            ->orderBy('edisi', 'desc')
            ->value('kodebanpt');
    }
}


