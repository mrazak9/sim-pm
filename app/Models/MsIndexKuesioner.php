<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MsIndexKuesioner extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.ms_indexkuesioner';
    protected $primaryKey = 'kodeindex';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'kodeindex',
        'keteranganindex',
        'minnilai',
        'maknilai',
        't_username',
        't_ipaddress',
        't_updatetime',
    ];

    protected $casts = [
        'minnilai' => 'decimal:2',
        'maknilai' => 'decimal:2',
    ];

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

