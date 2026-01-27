<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BadanSertifikasiIso extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.ms_biroiso';
    protected $primaryKey = 'kodebiroiso';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kodebiroiso',
        'namabiroiso',
        'alamat',
        'kota',
        'negara',
        'telp',
        'email',
        't_username',
        't_ipaddress',
        't_updatetime',
    ];

    protected $casts = [
        't_updatetime' => 'datetime',
    ];

    // Accessors
    public function getIdAttribute()
    {
        return $this->attributes['kodebiroiso'] ?? null;
    }

    public function getKodeAttribute()
    {
        return $this->attributes['kodebiroiso'] ?? null;
    }

    public function getNamaAttribute()
    {
        return $this->attributes['namabiroiso'] ?? null;
    }
}

