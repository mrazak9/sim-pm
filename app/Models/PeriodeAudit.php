<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodeAudit extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.au_periodeaudit';
    protected $primaryKey = 'periodeaudit';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'periodeaudit',
        'keterangan',
        'isaktif',
        'tglawal',
        'tglakhir',
        't_username',
        't_ipaddress',
        't_updatetime',
    ];

    protected $casts = [
        'tglawal' => 'date',
        'tglakhir' => 'date',
        't_updatetime' => 'datetime',
    ];

    // Accessors
    public function getIdAttribute()
    {
        return $this->attributes['periodeaudit'] ?? null;
    }

    public function getKodeAttribute()
    {
        return $this->attributes['periodeaudit'] ?? null;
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

