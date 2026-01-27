<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumenUsulan extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.iso_dokumenusulan';
    protected $primaryKey = ['nodokumen', 'idusulan'];
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'nodokumen',
        'idusulan',
        'filedokumenusul',
        't_username',
        't_ipaddress',
        't_updatetime',
    ];

    // Override untuk composite primary key
    protected function setKeysForSaveQuery($query)
    {
        $query->where('nodokumen', $this->getAttribute('nodokumen'))
            ->where('idusulan', $this->getAttribute('idusulan'));
        return $query;
    }

    // ==========================================
    // ACCESSORS
    // ==========================================

    public function getFilePathAttribute()
    {
        return $this->attributes['filedokumenusul'] ?? null;
    }

    public function getFileNameAttribute()
    {
        $path = $this->file_path;
        if (!$path) return null;
        return basename($path);
    }

    // ==========================================
    // RELATIONSHIPS
    // ==========================================

    public function usulan()
    {
        return $this->belongsTo(UsulanDokumen::class, 'idusulan', 'idusulan');
    }
}

