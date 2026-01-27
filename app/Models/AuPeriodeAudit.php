<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuPeriodeAudit extends Model
{
    use HasFactory;

    protected $connection = 'simmutu';
    protected $table = 'mutu.au_periodeaudit';
    protected $primaryKey = 'periodeaudit';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'periodeaudit',
        'keterangan',
        'tglawal',
        'tglakhir',
        'is_active',
        't_ipaddress',
        't_updatetime',
        't_username',
    ];

    protected $casts = [
        'tglawal' => 'date',
        'tglakhir' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Relationship dengan penugasan
     */
    public function penugasan()
    {
        return $this->hasMany(AuPenugasan::class, 'periodeaudit', 'periodeaudit');
    }

    /**
     * Scope untuk periode aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Boot method untuk auto-fill tracking fields
     */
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

