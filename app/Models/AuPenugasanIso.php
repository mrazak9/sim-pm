<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuPenugasanIso extends Model
{
    use HasFactory;

    protected $connection = 'simmutu';
    protected $table = 'mutu.au_penugasaniso';
    protected $primaryKey = 'periodeauditiso';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'periodeauditiso',
        'nosk',
        'perihal',
        'tglsktgs',
        'pemberitugas',
        'temaaudit',
        'lingkup',
        'tglawalrapat',
        'tglakhirrapat',
        'fileskiso',
        't_ipaddress',
        't_updatetime',
        't_username',
        'namapemberitugas'
    ];

    protected $casts = [
        'tglsktgs' => 'date',
        'tglawalrapat' => 'date',
        'tglakhirrapat' => 'date',
        'pemberitugas' => 'integer'
    ];

    public function periodeAuditIso()
    {
        return $this->belongsTo(AuPeriodeAuditIso::class, 'periodeauditiso', 'periodeauditiso');
    }
}

