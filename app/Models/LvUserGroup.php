<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LvUserGroup extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.lv_usergroup';
    protected $primaryKey = 'kodegroup';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'kodegroup',
        'namagroup',
        't_username',
        't_ipaddress',
        't_updatetime',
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

