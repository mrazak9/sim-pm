<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManajemenRepresentatif extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.iso_mr';
    protected $primaryKey = 'idmr';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'nip',
        'namalengkap',
        'tglawal',
        'tglakhir',
        'nosk',
        'tglsk',
        'fileskmr',
        'isaktif',
        't_username',
        't_ipaddress',
        't_updatetime',
    ];

    protected $casts = [
        'tglawal' => 'date',
        'tglakhir' => 'date',
        'tglsk' => 'date',
    ];

    // ==========================================
    // ACCESSORS
    // ==========================================

    public function getIdAttribute()
    {
        return $this->attributes['idmr'] ?? null;
    }

    public function getNamaAttribute()
    {
        return $this->attributes['namalengkap'] ?? null;
    }

    public function getIsAktifAttribute()
    {
        return ($this->attributes['isaktif'] ?? 'N') === 'Y';
    }

    /**
     * Extract NIP from namalengkap (format: "NIP - NAMA")
     */
    public function getNipFromNamaAttribute()
    {
        $nama = $this->attributes['namalengkap'] ?? '';
        if (str_contains($nama, ' - ')) {
            return explode(' - ', $nama)[0];
        }
        return $this->attributes['nip'] ?? null;
    }

    // ==========================================
    // SCOPES
    // ==========================================

    public function scopeAktif($query)
    {
        return $query->where('isaktif', 'Y');
    }

    public function scopeByNip($query, $nip)
    {
        return $query->where(function ($q) use ($nip) {
            $q->where('nip', $nip)
                ->orWhere('namalengkap', 'LIKE', $nip . ' - %');
        });
    }
}

