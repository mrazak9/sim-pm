<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuAkarPenyebab extends Model
{
    use HasFactory;

    protected $connection = 'simmutu';
    protected $table = 'mutu.au_akarpenyebab';
    protected $primaryKey = 'kodeakarpenyebab';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'notemuan',
        'kodelap',
        'akarpenyebab',
        't_ipaddress',
        't_updatetime',
        't_username',
    ];

    public function temuanAudit()
    {
        return $this->belongsTo(AuTemuanAudit::class, ['notemuan', 'kodelap'], ['notemuan', 'kodelap']);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->t_ipaddress = request()->ip();
            $model->t_updatetime = now()->format('Y-m-d H:i:s');
            $model->t_username = auth()->user()->username ?? 'system';
        });
    }
}

