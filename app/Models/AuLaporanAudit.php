<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuLaporanAudit extends Model
{
    use HasFactory;

    protected $connection = 'simmutu';
    protected $table = 'mutu.au_laporanaudit';
    protected $primaryKey = 'kodelap';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kodelap',
        'periodeaudit',
        'kodeunit',
        'keterangan',
        'isselesai',
        'maksudaudit',
        'tujuanaudit',
        'ruanglingkupaudit',
        'tglaudit',
        'tglberitaacara',
        'ketuabpm',
        'kesimpulan',
        'tglttdlaporan',
        'ketuatim',
        'rekomendasi',
        'tglauditakhir',
        't_ipaddress',
        't_updatetime',
        't_username',
    ];

    protected $casts = [
        'tglaudit' => 'date',
        'tglberitaacara' => 'date',
        'tglttdlaporan' => 'date',
        'tglauditakhir' => 'date',
    ];

    // Relationships
    public function periodeAudit()
    {
        return $this->belongsTo(PeriodeAudit::class, 'periodeaudit', 'periodeaudit');
    }

    public function unit()
    {
        return $this->belongsTo(MsUnit::class, 'kodeunit', 'kodeunit');
    }

    public function pelaksanaan()
    {
        return $this->hasMany(AuPelaksanaan::class, 'kodelap', 'kodelap');
    }

    public function jadwalAudit()
    {
        return $this->hasMany(AuJadwalAudit::class, 'kodelap', 'kodelap');
    }

    public function checklist()
    {
        return $this->hasMany(AuChecklist::class, 'kodelap', 'kodelap');
    }

    public function saranAudit()
    {
        return $this->hasMany(AuSaranAudit::class, 'kodelap', 'kodelap');
    }

    public function temuanAudit()
    {
        return $this->hasMany(AuTemuanAudit::class, 'kodelap', 'kodelap');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->t_ipaddress = request()->ip();
            $model->t_updatetime = now()->format('Y-m-d H:i:s');
            $model->t_username = auth()->user()->username ?? 'system';
        });

        static::updating(function ($model) {
            $model->t_ipaddress = request()->ip();
            $model->t_updatetime = now()->format('Y-m-d H:i:s');
            $model->t_username = auth()->user()->username ?? 'system';
        });
    }
}

