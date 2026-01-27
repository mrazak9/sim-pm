<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MsUnit extends Model
{
    use HasFactory;

    protected $connection = 'simmutu';
    protected $table = 'mutu.ms_unit';
    protected $primaryKey = 'kodeunit';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kodeunit',
        'namaunit',
        'keterangan',
    ];
}

