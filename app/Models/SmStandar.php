<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmStandar extends Model
{
    protected $connection = 'legacy';
    protected $table = 'mutu.sm_standar';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'namastandar',
    ];
}
