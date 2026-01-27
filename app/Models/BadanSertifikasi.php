<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BadanSertifikasi extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.ms_biro';
    protected $primaryKey = 'kodebiro';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kodebiro',
        'namabiro',
        'alamat',
        'kota',
        'negara',
        'telp',
        'email',
        't_username',
        't_ipaddress',
        't_updatetime',
    ];

    // Accessors
    public function getIdAttribute()
    {
        return $this->attributes['kodebiro'] ?? null;
    }

    public function getKodeAttribute()
    {
        return $this->attributes['kodebiro'] ?? null;
    }

    public function getNamaAttribute()
    {
        return $this->attributes['namabiro'] ?? null;
    }
}

