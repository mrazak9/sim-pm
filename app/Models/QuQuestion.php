<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuQuestion extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.qu_question';
    protected $primaryKey = 'noquestion';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'noquestion',
        'kodequestion',
        'question',
        'kodeat',
        'parentquestion',
        'infoleft',
        'inforight',
        't_username',
        't_ipaddress',
        't_updatetime',
    ];

    protected $casts = [
        'noquestion' => 'integer',
        'kodeat' => 'integer',
        'parentquestion' => 'integer',
        'infoleft' => 'integer',
        'inforight' => 'integer',
    ];

    public function answerType()
    {
        return $this->belongsTo(MsAnswerType::class, 'kodeat', 'kodeat');
    }

    public function parent()
    {
        return $this->belongsTo(QuQuestion::class, 'parentquestion', 'noquestion');
    }

    public function children()
    {
        return $this->hasMany(QuQuestion::class, 'parentquestion', 'noquestion')
            ->orderBy('infoleft');
    }

    // Get all descendants using nested set
    public function descendants()
    {
        return self::where('infoleft', '>', $this->infoleft)
            ->where('inforight', '<', $this->inforight)
            ->orderBy('infoleft');
    }

    // Get depth level
    public function getDepthAttribute()
    {
        if (!$this->parentquestion) {
            return 0;
        }
        return self::where('infoleft', '<', $this->infoleft)
            ->where('inforight', '>', $this->inforight)
            ->count();
    }

    // Check if node is leaf
    public function getIsLeafAttribute()
    {
        return ($this->inforight - $this->infoleft) === 1;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->noquestion)) {
                $max = self::max('noquestion') ?? 0;
                $model->noquestion = $max + 1;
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

