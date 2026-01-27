<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkAuditorIso extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.au_pengangkataniso';
    protected $primaryKey = 'pengangkataniso';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'pengangkataniso',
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
        return $this->attributes['pengangkataniso'] ?? null;
    }

    public function getKodeAttribute()
    {
        return $this->attributes['pengangkataniso'] ?? null;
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

