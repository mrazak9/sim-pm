<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BpJenisbuku extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.bp_jenisbuku';
    protected $primaryKey = 'kodejenisbuku';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kodejenisbuku',
        'jenisbuku',
    ];

    public static function getListData($orderBy = 'kodejenisbuku', $orderDir = 'asc')
    {
        return self::orderBy($orderBy, $orderDir)->get();
    }

    public static function insertInPlace($data)
    {
        return self::create($data);
    }

    public static function updateInPlace($kodejenisbuku, $data)
    {
        $record = self::find($kodejenisbuku);
        if ($record) {
            $record->update($data);
            return $record;
        }
        return null;
    }
}

