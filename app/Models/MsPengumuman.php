<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MsPengumuman extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.ms_pengumuman';
    protected $primaryKey = 'idpengumuman';
    public $timestamps = false;

    protected $fillable = [
        'judulberita',
        'jenis',
        'isipengumuman',
        'tglexpired',
        'tglpost',
        't_ipaddress',
        't_updatetime',
        't_username',
    ];

    protected $casts = [
        'tglpost' => 'date',
        'tglexpired' => 'date',
    ];

    /**
     * Get jenis berita options
     */
    public static function jenisBerita(): array
    {
        return [
            'P' => 'Pengumuman',
            'B' => 'Berita',
            'I' => 'Info',
        ];
    }

    /**
     * Get jenis label attribute
     */
    public function getJenisLabelAttribute(): string
    {
        return self::jenisBerita()[$this->jenis] ?? $this->jenis;
    }

    /**
     * Check if pengumuman is expired
     */
    public function getIsExpiredAttribute(): bool
    {
        return $this->tglexpired && $this->tglexpired < now();
    }

    /**
     * Check if pengumuman is active
     */
    public function getIsActiveAttribute(): bool
    {
        $now = now();
        $isPosted = !$this->tglpost || $this->tglpost <= $now;
        $notExpired = !$this->tglexpired || $this->tglexpired >= $now;
        return $isPosted && $notExpired;
    }
}

