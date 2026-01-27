<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RkProgramRenstra extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.rk_programrenstra';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'kode',
        'namarenstra',
    ];
}

