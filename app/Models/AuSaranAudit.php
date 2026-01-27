<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuSaranAudit extends Model
{
    use HasFactory;

    protected $connection = 'simmutu';
    protected $table = 'mutu.au_saranaudit';
    protected $primaryKey = 'kodesaranaudit';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'kodelap',
        'skor',
        'predikat',
        'temuan',
        'saran',
        't_ipaddress',
        't_updatetime',
        't_username',
    ];

    public function laporanAudit()
    {
        return $this->belongsTo(AuLaporanAudit::class, 'kodelap', 'kodelap');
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

