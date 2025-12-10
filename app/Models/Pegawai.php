<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    protected $table = 'simpeg.pegawai';
    protected $primaryKey = 'idpeg';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'idpeg',
        'namapeg',
        'nip',
        'nidn',
        'email'
    ];
}
