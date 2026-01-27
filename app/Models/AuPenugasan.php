<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuPenugasan extends Model
{
    use HasFactory;

    protected $connection = 'simmutu';
    protected $table = 'mutu.au_penugasan';
    protected $primaryKey = 'periodeaudit';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'periodeaudit',
        'nosk',
        'perihal',
        'tglsktgs',
        'pemberitugas',
        'temaaudit',
        'lingkup',
        'tglawalrapat',
        'tglakhirrapat',
        'filesk',
        'namapemberitugas',
        'jadwalaudit',
        't_ipaddress',
        't_updatetime',
        't_username',
    ];

    protected $casts = [
        'tglsktgs' => 'date',
        'tglawalrapat' => 'date',
        'tglakhirrapat' => 'date',
        'pemberitugas' => 'integer',
    ];

    /**
     * Relationship dengan periode audit
     */
    public function periodeAudit()
    {
        return $this->belongsTo(AuPeriodeAudit::class, 'periodeaudit', 'periodeaudit');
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

