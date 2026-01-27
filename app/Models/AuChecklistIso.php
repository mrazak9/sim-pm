<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuChecklistIso extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.au_checklistiso';
    protected $primaryKey = 'nochecklistiso';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'nochecklistiso',
        'standar',
        'klausul',
        'referensi',
        'dokumen',
        'isaktif',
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
        return $this->attributes['nochecklistiso'] ?? null;
    }

    public function getKodeAttribute()
    {
        return $this->attributes['nochecklistiso'] ?? null;
    }

    public function getPertanyaanAttribute()
    {
        return $this->attributes['standar'] ?? null;
    }

    public function getKlausulAttribute()
    {
        return $this->attributes['klausul'] ?? null;
    }

    public function getReferensiAttribute()
    {
        return $this->attributes['referensi'] ?? null;
    }

    public function getBuktiAttribute()
    {
        return $this->attributes['dokumen'] ?? null;
    }

    public function getIsAktifAttribute()
    {
        return ($this->attributes['isaktif'] ?? 'T') === 'Y';
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('isaktif', 'Y');
    }

    public function scopeByKlausul($query, $klausul)
    {
        return $query->where('klausul', $klausul);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('nochecklistiso');
    }
}

