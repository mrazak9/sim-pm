<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BpLevelakses extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.bp_levelakses';
    protected $primaryKey = 'kodelevel';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kodelevel',
        'namalevelakses',
    ];

    public static function getListData($orderBy = 'kodelevel', $orderDir = 'asc')
    {
        return self::orderBy($orderBy, $orderDir)->get();
    }

    public static function insertInPlace($data)
    {
        return self::create($data);
    }

    public static function updateInPlace($kodelevel, $data)
    {
        $record = self::find($kodelevel);
        if ($record) {
            $record->update($data);
            return $record;
        }
        return null;
    }
}

