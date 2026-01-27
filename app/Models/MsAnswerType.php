<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MsAnswerType extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.ms_answertype';
    protected $primaryKey = 'kodeat';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'kodeat',
        'answertype',
        'kodeac',
        't_username',
        't_ipaddress',
        't_updatetime',
    ];

    public function answerChoice()
    {
        return $this->belongsTo(LvAnsChoice::class, 'kodeac', 'kodeac');
    }

    public function answerItems()
    {
        return $this->hasMany(MsAnswerItem::class, 'kodeat', 'kodeat');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->kodeat)) {
                $max = self::max('kodeat') ?? 0;
                $model->kodeat = $max + 1;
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

