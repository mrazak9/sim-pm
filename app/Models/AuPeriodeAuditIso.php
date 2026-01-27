<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuPeriodeAuditIso extends Model
{
    use HasFactory;

    protected $connection = 'simmutu';
    protected $table = 'mutu.au_periodeauditiso';
    protected $primaryKey = 'periodeauditiso';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'periodeauditiso',
        'namaperiode',
        'tglawal',
        'tglakhir',
        'status',
        't_ipaddress',
        't_updatetime',
        't_username'
    ];

    protected $casts = [
        'tglawal' => 'date',
        'tglakhir' => 'date'
    ];

    public function penugasanIso()
    {
        return $this->hasMany(AuPenugasanIso::class, 'periodeauditiso', 'periodeauditiso');
    }
}

