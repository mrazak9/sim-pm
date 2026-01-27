<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LvAnsChoice extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.lv_anschoice';
    protected $primaryKey = 'kodeac';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'kodeac',
        'answerchoice',
    ];

    public function answerTypes()
    {
        return $this->hasMany(MsAnswerType::class, 'kodeac', 'kodeac');
    }
}

