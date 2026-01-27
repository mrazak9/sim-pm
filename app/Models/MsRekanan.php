<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MsRekanan extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.ms_rekanan';
    protected $primaryKey = 'idrekanan';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'idrekanan',
        'namarekanan',
        'telepon',
        'email',
        'alamatrekanan',
        'jenisrekanan',
        'walimahasiswa',
        't_username',
        't_ipaddress',
        't_updatetime',
    ];

    // Jenis Rekanan Constants
    const JENIS_WALI = 'W';
    const JENIS_PERUSAHAAN = 'P';

    public static function getJenisOptions()
    {
        return [
            self::JENIS_WALI => 'Wali Mahasiswa',
            self::JENIS_PERUSAHAAN => 'Perusahaan',
        ];
    }

    public function getJenisLabelAttribute()
    {
        $options = self::getJenisOptions();
        return $options[$this->jenisrekanan] ?? $this->jenisrekanan;
    }
}

