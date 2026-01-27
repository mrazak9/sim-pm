<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MsAnswerItem extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.ms_answeritem';
    protected $primaryKey = 'kodeai';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'kodeai',
        'kodeat',
        'valstring',
        't_username',
        't_ipaddress',
        't_updatetime',
    ];

    public function answerType()
    {
        return $this->belongsTo(MsAnswerType::class, 'kodeat', 'kodeat');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->kodeai)) {
                $max = self::max('kodeai') ?? 0;
                $model->kodeai = $max + 1;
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

