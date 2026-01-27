<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramStudi extends Model
{
    use HasFactory;

    // Gunakan koneksi legacy
    protected $connection = 'simmutu';

    // Gunakan tabel dari database lama dengan schema
    protected $table = 'aipt.ak_prodi';

    // Primary key dari tabel lama (epskodeprodi)
    protected $primaryKey = 'epskodeprodi';

    // Primary key bukan auto-increment
    public $incrementing = false;

    // Primary key adalah string
    protected $keyType = 'string';

    // Tidak ada timestamps di tabel lama
    public $timestamps = false;

    protected $fillable = [
        'epskodeprodi',
        'nama_program_studi',
        'kode_jenjang_studi',
        'kodeunit',
        'tgl_berdiri',
        'sks_lulus',
        'gelar',
        'deskgelar',
        'statusbuka',
        'statusakreditasi',
        'kode_akreditasi',
        'visi',
        'misi',
        'tujuan',
        'deskgelaren',
        'min_sks_sidang',
        'no_sk_ban',
        'tgl_sk_ban',
        'tgl_akhir_sk_ban',
    ];

    protected $casts = [
        'sks_lulus' => 'integer',
        'min_sks_sidang' => 'integer',
        'kode_akreditasi' => 'string',
        'tgl_berdiri' => 'date',
        'tgl_sk_ban' => 'date',
        'tgl_akhir_sk_ban' => 'date',
    ];

    // Accessor untuk compatibility dengan frontend
    public function getIdAttribute()
    {
        return $this->attributes['epskodeprodi'] ?? null;
    }

    public function getKodeProdiAttribute()
    {
        return $this->attributes['epskodeprodi'] ?? null;
    }

    public function getNamaProdiAttribute()
    {
        return $this->attributes['nama_program_studi'] ?? null;
    }

    public function getJenjangAttribute()
    {
        return $this->attributes['kode_jenjang_studi'] ?? null;
    }

    public function getUnitKerjaIdAttribute()
    {
        return $this->attributes['kodeunit'] ?? null;
    }

    public function getIsActiveAttribute()
    {
        // statusbuka: Y = active, N = inactive
        return ($this->attributes['statusbuka'] ?? 'N') === 'Y';
    }

    public function getAkreditasiAttribute()
    {
        return $this->attributes['statusakreditasi'] ?? null;
    }

    public function getPeringkatAkreditasiAttribute()
    {
        return $this->attributes['kode_akreditasi'] ?? null;
    }

    public function getDeskripsiGelarAttribute()
    {
        return $this->attributes['deskgelar'] ?? null;
    }

    // Accessor untuk field yang tidak ada di tabel legacy (return null)
    public function getCreatedAtAttribute()
    {
        return null;
    }

    public function getUpdatedAtAttribute()
    {
        return null;
    }

    public function getWebsiteAttribute()
    {
        return null;
    }

    public function getTeleponAttribute()
    {
        return null;
    }

    public function getEmailAttribute()
    {
        return null; // Ada di legacy tapi semua NULL
    }

    // Relationships - gunakan kodeunit sebagai key
    public function unitKerja()
    {
        return $this->belongsTo(
            UnitKerja::class,
            'kodeunit',     // FK di tabel ini
            'kodeunit'      // PK di tabel unit_kerja (legacy)
        );
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('statusbuka', 'Y');
    }

    public function scopeByJenjang($query, $jenjang)
    {
        return $query->where('kode_jenjang_studi', $jenjang);
    }

    public function scopeByUnitKerja($query, $unitKerjaId)
    {
        return $query->where('kodeunit', $unitKerjaId);
    }

    public function scopeByAkreditasi($query, $akreditasi)
    {
        return $query->where('kode_akreditasi', $akreditasi);
    }
}

