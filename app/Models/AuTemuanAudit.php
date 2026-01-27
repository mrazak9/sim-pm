<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuTemuanAudit extends Model
{
    use HasFactory;

    protected $connection = 'simmutu';
    protected $table = 'mutu.au_temuanaudit';
    protected $primaryKey = 'notemuan';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'notemuan',
        'kodelap',
        'auditee',
        'lingkupaudit',
        'bagian',
        'kriteria',
        'tglselesaikoreksi',
        'tglaudit',
        'statuskoreksi',
        'wakilmanajemen',
        'rencanatindakankoreksi',
        'tglrencanakoreksi',
        'nochecklist',
        'mayor',
        'minor',
        'observasi',
        't_ipaddress',
        't_updatetime',
        't_username',
    ];

    protected $casts = [
        'tglaudit' => 'date',
        'tglselesaikoreksi' => 'date',
        'tglrencanakoreksi' => 'date',
        'mayor' => 'integer',
        'minor' => 'integer',
        'observasi' => 'integer',
        'statuskoreksi' => 'integer',
        'nochecklist' => 'integer',
    ];

    public function laporanAudit()
    {
        return $this->belongsTo(AuLaporanAudit::class, 'kodelap', 'kodelap');
    }

    // Uraian Temuan (au_uraian)
    public function uraian()
    {
        return $this->hasMany(AuUraian::class, 'notemuan', 'notemuan');
    }

    // Akar Penyebab (au_akarpenyebab)
    public function akarPenyebab()
    {
        return $this->hasMany(AuAkarPenyebab::class, 'notemuan', 'notemuan');
    }

    // Analisis Penyebab (au_analispenyebab)
    public function analisisPenyebab()
    {
        return $this->hasMany(AuAnalisisPenyebab::class, 'notemuan', 'notemuan');
    }

    // Akibat (au_akibat)
    public function akibat()
    {
        return $this->hasMany(AuAkibat::class, 'notemuan', 'notemuan');
    }

    // Saran Perbaikan (au_saranperbaikan)
    public function saranPerbaikan()
    {
        return $this->hasMany(AuSaranPerbaikan::class, 'notemuan', 'notemuan');
    }

    // Tindakan Koreksi (au_tindakankoreksi)
    public function tindakanKoreksi()
    {
        return $this->hasMany(AuTindakanKoreksi::class, 'notemuan', 'notemuan');
    }

    public function tindakanTemuan()
    {
        return $this->hasMany(AuTindakanTemuan::class, 'notemuan', 'notemuan');
    }

    public function tindakanPenyebab()
    {
        return $this->hasMany(AuTindakanPenyebab::class, 'notemuan', 'notemuan');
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

