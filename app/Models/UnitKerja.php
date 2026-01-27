<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitKerja extends Model
{
    use HasFactory;

    // Gunakan koneksi legacy
    protected $connection = 'simmutu';

    // Gunakan tabel dari database lama dengan schema
    protected $table = 'gate.ms_unit';

    // Primary key dari tabel lama (kodeunit adalah PK)
    protected $primaryKey = 'kodeunit';

    // Primary key bukan auto-increment
    public $incrementing = false;

    // Primary key adalah string
    protected $keyType = 'string';

    // Tidak ada timestamps di tabel lama
    public $timestamps = false;

    protected $fillable = [
        'kodeunit',
        'kodeunitparent',
        'namaunit',
        'namasingkat',
        'level',
        'infoleft',
        'inforight',
        'programpend',
        'idunit',
        'idunitparent',
        'isakad',
    ];

    protected $casts = [
        'isakad' => 'integer',
        'level' => 'integer',
        'idunit' => 'integer',
        'idunitparent' => 'integer',
    ];

    // Accessor untuk compatibility dengan frontend
    public function getKodeUnitAttribute()
    {
        return $this->attributes['kodeunit'] ?? null;
    }

    public function getNamaUnitAttribute()
    {
        return $this->attributes['namaunit'] ?? null;
    }

    // is_active - Tidak ada di database legacy, return true untuk semua
    // Karena data di legacy dianggap semua aktif
    public function getIsActiveAttribute()
    {
        return true; // Semua unit dianggap aktif
    }

    // jenis_unit - Tidak ada di database legacy, return null
    // Frontend bisa gunakan field 'level' untuk kategorisasi jika perlu
    public function getJenisUnitAttribute()
    {
        return null; // Tidak ada di database legacy
    }

    // jenis_unit_label - Tidak ada di database legacy
    public function getJenisUnitLabelAttribute()
    {
        return null; // Tidak ada di database legacy
    }

    // Relationships - gunakan kodeunit sebagai key (PK)
    public function parent()
    {
        return $this->belongsTo(UnitKerja::class, 'kodeunitparent', 'kodeunit');
    }

    public function children()
    {
        return $this->hasMany(UnitKerja::class, 'kodeunitparent', 'kodeunit');
    }

    public function programStudis()
    {
        // Jika prodi juga dari legacy, sesuaikan foreign key-nya
        return $this->hasMany(ProgramStudi::class, 'unit_kerja_id', 'kodeunit');
    }

    // Scopes
    public function scopeActive($query)
    {
        // Semua data dianggap aktif, tidak perlu filter
        return $query;
    }

    public function scopeByJenis($query, $jenis)
    {
        // Filter berdasarkan level karena tidak ada field jenis
        if ($jenis === 'universitas') {
            return $query->where('level', 0);
        } elseif ($jenis === 'fakultas') {
            return $query->where('level', 1);
        }
        // Tidak bisa filter jenis lain karena tidak ada field
        return $query;
    }

    public function scopeRoots($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('kodeunitparent')
                ->orWhere('kodeunitparent', '');
        });
    }

    // Accessor tambahan untuk field yang diharapkan Resource
    public function getIdAttribute()
    {
        // Gunakan kodeunit sebagai ID (karena itu PK)
        return $this->attributes['kodeunit'] ?? null;
    }

    public function getNamaSingkatAttribute()
    {
        return $this->attributes['namasingkat'] ?? null;
    }

    public function getParentIdAttribute()
    {
        return $this->attributes['kodeunitparent'] ?? null;
    }

    // Accessor untuk field yang tidak ada di tabel legacy (return null/default)
    public function getEmailAttribute()
    {
        return null;
    }

    public function getTeleponAttribute()
    {
        return null;
    }

    public function getAlamatAttribute()
    {
        return null;
    }

    public function getWebsiteAttribute()
    {
        return null;
    }

    public function getDeskripsiAttribute()
    {
        return null;
    }

    public function getCreatedAtAttribute()
    {
        return null;
    }

    public function getUpdatedAtAttribute()
    {
        return null;
    }
}

