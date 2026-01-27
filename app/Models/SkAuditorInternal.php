<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkAuditorInternal extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.au_pengangkatan';
    protected $primaryKey = 'pengangkatan';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'pengangkatan',
        'keterangan',
        'isaktif',
        'tglsk',
        'nosk',
        't_username',
        't_ipaddress',
        't_updatetime',
    ];

    protected $casts = [
        'tglsk' => 'date',
        't_updatetime' => 'datetime',
    ];

    // Accessors
    public function getIdAttribute()
    {
        return $this->attributes['pengangkatan'] ?? null;
    }

    public function getKodeAttribute()
    {
        return $this->attributes['pengangkatan'] ?? null;
    }

    public function getIsAktifBoolAttribute()
    {
        return $this->attributes['isaktif'] === 'Y';
    }

    // Scopes
    public function scopeAktif($query)
    {
        return $query->where('isaktif', 'Y');
    }

    public function scopeNonAktif($query)
    {
        return $query->where('isaktif', 'T');
    }
}

