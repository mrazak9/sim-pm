<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisDokumen extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.iso_jenisdoc';
    protected $primaryKey = 'kodejnsdoc';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kodejnsdoc',
        'jnsdoc',
        'formatdoc',
        'isaktif',
        'nourut',
        'tipedoc',
        'formatnodoc',
        'acuankodejnsdoc',
        't_username',
        't_ipaddress',
        't_updatetime',
    ];

    // ==========================================
    // ACCESSORS
    // ==========================================

    public function getIdAttribute()
    {
        return $this->attributes['kodejnsdoc'] ?? null;
    }

    public function getKodeAttribute()
    {
        return $this->attributes['kodejnsdoc'] ?? null;
    }

    public function getNamaAttribute()
    {
        return $this->attributes['jnsdoc'] ?? null;
    }

    public function getTipeAttribute()
    {
        return $this->attributes['tipedoc'] ?? null;
    }

    public function getTipeLabelAttribute()
    {
        return match ($this->tipedoc) {
            'I' => 'Internal',
            'E' => 'Eksternal',
            default => '-',
        };
    }

    public function getIsAktifAttribute()
    {
        return ($this->attributes['isaktif'] ?? 'N') === 'Y';
    }

    // ==========================================
    // SCOPES
    // ==========================================

    public function scopeAktif($query)
    {
        return $query->where('isaktif', 'Y');
    }

    public function scopeInternal($query)
    {
        return $query->where('tipedoc', 'I');
    }

    public function scopeEksternal($query)
    {
        return $query->where('tipedoc', 'E');
    }

    // ==========================================
    // RELATIONSHIPS
    // ==========================================

    public function usulanDokumen()
    {
        return $this->hasMany(UsulanDokumen::class, 'kodejnsdoc', 'kodejnsdoc');
    }
}

