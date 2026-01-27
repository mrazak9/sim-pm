<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SettingBorangUI extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.bp_settingborang_ui';
    public $timestamps = false;

    protected $fillable = [
        'periodebanpt',
        'kodeunit',
        'kodebanpt',
    ];

    /**
     * Get settings for periode and unit
     */
    public static function getSettingsByPeriodeAndUnit($periodebanpt, $kodeunit)
    {
        return self::where('periodebanpt', $periodebanpt)
            ->where('kodeunit', $kodeunit)
            ->get();
    }

    /**
     * Get all settings for periode
     */
    public static function getSettingsByPeriode($periodebanpt)
    {
        return self::where('periodebanpt', $periodebanpt)->get();
    }

    /**
     * Save settings for unit
     */
    public static function saveSetting($periodebanpt, $kodeunit, $kodebanptArray)
    {
        // Delete existing settings
        self::where('periodebanpt', $periodebanpt)
            ->where('kodeunit', $kodeunit)
            ->delete();

        // Insert new settings
        $records = [];
        foreach ($kodebanptArray as $kodebanpt) {
            $records[] = [
                'periodebanpt' => $periodebanpt,
                'kodeunit' => $kodeunit,
                'kodebanpt' => $kodebanpt,
            ];
        }

        if (!empty($records)) {
            return self::insert($records);
        }

        return true;
    }

    /**
     * Delete all settings for periode
     */
    public static function deleteSettingsByPeriode($periodebanpt)
    {
        return self::where('periodebanpt', $periodebanpt)->delete();
    }

    /**
     * Delete settings for unit
     */
    public static function deleteSettingsByUnit($periodebanpt, $kodeunit)
    {
        return self::where('periodebanpt', $periodebanpt)
            ->where('kodeunit', $kodeunit)
            ->delete();
    }
}

