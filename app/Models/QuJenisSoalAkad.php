<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuJenisSoalAkad extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.qu_jenissoalakad';
    protected $primaryKey = 'idjenissoal';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'idjenissoal',
        'namajenissoal',
        't_username',
        't_ipaddress',
        't_updatetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->idjenissoal)) {
                $model->idjenissoal = self::max('idjenissoal') + 1;
            }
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

