<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AkademikSetting extends Model
{
    protected $connection = 'akademik';
    protected $table = 'ms_setting';

    /**
     * Get last periode from akademik.ms_setting
     */
    public static function getLastPeriode()
    {
        $setting = DB::connection('akademik')
            ->table('ms_setting')
            ->select('periodesekarang')
            ->first();

        return $setting ? $setting->periodesekarang : null;
    }
}
