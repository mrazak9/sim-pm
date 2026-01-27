<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahunAkademik extends Model
{
    // Gunakan koneksi legacy
    protected $connection = 'simmutu';

    // Gunakan tabel dari database lama dengan schema
    protected $table = 'mutu.qu_periodeakad';

    // Primary key dari tabel lama
    protected $primaryKey = 'idperiode';

    // Primary key bukan auto-increment
    public $incrementing = false;

    // Primary key adalah string
    protected $keyType = 'string';

    // Tidak ada timestamps standar Laravel
    public $timestamps = false;

    // Field yang bisa diisi
    protected $fillable = [
        'idperiode',
        'namaperiode',
        't_username',
        't_ipaddress',
        't_updatetime',
    ];

    // ==========================================
    // ACCESSORS untuk compatibility dengan frontend
    // ==========================================

    /**
     * Get ID (mapped from idperiode)
     */
    public function getIdAttribute()
    {
        return $this->attributes['idperiode'] ?? null;
    }

    /**
     * Get kode_tahun (mapped from idperiode)
     */
    public function getKodeTahunAttribute()
    {
        return $this->attributes['idperiode'] ?? null;
    }

    /**
     * Get nama_tahun (mapped from namaperiode)
     */
    public function getNamaTahunAttribute()
    {
        return $this->attributes['namaperiode'] ?? null;
    }

    /**
     * Get semester from idperiode
     * Format idperiode: YYYYS (contoh: 20151 = Gasal 2015, 20152 = Genap 2015, 20153 = Pendek 2015)
     */
    public function getSemesterAttribute()
    {
        $idperiode = $this->attributes['idperiode'] ?? '';
        $semesterCode = substr($idperiode, -1);

        return match ($semesterCode) {
            '1' => 'Gasal',
            '2' => 'Genap',
            '3' => 'Pendek',
            default => null,
        };
    }

    /**
     * Get semester code (1, 2, or 3)
     */
    public function getSemesterCodeAttribute()
    {
        $idperiode = $this->attributes['idperiode'] ?? '';
        return substr($idperiode, -1);
    }

    /**
     * Get tahun from idperiode
     */
    public function getTahunAttribute()
    {
        $idperiode = $this->attributes['idperiode'] ?? '';
        return substr($idperiode, 0, 4);
    }

    /**
     * Legacy tidak punya tanggal, return null
     */
    public function getTanggalMulaiAttribute()
    {
        return null;
    }

    /**
     * Legacy tidak punya tanggal, return null
     */
    public function getTanggalSelesaiAttribute()
    {
        return null;
    }

    /**
     * Legacy tidak punya is_active, default true
     */
    public function getIsActiveAttribute()
    {
        return true;
    }

    // ==========================================
    // SCOPES
    // ==========================================

    /**
     * Scope untuk filter by semester code
     */
    public function scopeBySemester($query, $semester)
    {
        // Convert semester name to code if needed
        $semesterCode = match (strtolower($semester)) {
            'gasal', '1' => '1',
            'genap', '2' => '2',
            'pendek', '3' => '3',
            default => $semester,
        };

        return $query->where('idperiode', 'LIKE', '%' . $semesterCode);
    }

    /**
     * Scope untuk filter by tahun
     */
    public function scopeByTahun($query, $tahun)
    {
        return $query->where('idperiode', 'LIKE', $tahun . '%');
    }

    /**
     * Scope untuk search
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('idperiode', 'LIKE', "%{$search}%")
                ->orWhere('namaperiode', 'LIKE', "%{$search}%");
        });
    }

    /**
     * Scope untuk order by periode descending (terbaru dulu)
     */
    public function scopeLatest($query)
    {
        return $query->orderByDesc('idperiode');
    }

    // ==========================================
    // HELPER METHODS
    // ==========================================

    /**
     * Get formatted label for dropdown
     */
    public function getLabelAttribute()
    {
        return $this->namaperiode;
    }

    /**
     * Check if this is current period (approximate based on idperiode)
     */
    public function isCurrent(): bool
    {
        $currentYear = date('Y');
        $currentMonth = (int) date('m');

        // Determine current semester based on month
        // Gasal: Aug-Dec, Genap: Feb-Jul, Pendek: Jul-Aug
        if ($currentMonth >= 8 && $currentMonth <= 12) {
            $expectedCode = $currentYear . '1'; // Gasal
        } elseif ($currentMonth >= 2 && $currentMonth <= 7) {
            $expectedCode = ($currentYear - 1) . '2'; // Genap (tahun akademik sebelumnya)
        } else {
            $expectedCode = ($currentYear - 1) . '3'; // Pendek
        }

        return $this->idperiode === $expectedCode;
    }
}

