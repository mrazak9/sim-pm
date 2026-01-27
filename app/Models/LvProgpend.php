<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LvProgpend extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.lv_progpend';
    protected $primaryKey = 'program';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'program',
        'namaprogram',
    ];
}

