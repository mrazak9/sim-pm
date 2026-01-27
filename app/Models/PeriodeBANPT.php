<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodeBANPT extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.bp_periodebanpt';
    protected $primaryKey = 'periodebanpt';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'periodebanpt',
        'semester',
        'tahun',
        'namaperiodebanpt',
        'tglawal',
        'tglakhir',
        'tglawalnilai',
        'tglakhirnilai',
        'isaktif',
    ];

    protected $casts = [
        'tglawal' => 'date',
        'tglakhir' => 'date',
        'tglawalnilai' => 'date',
        'tglakhirnilai' => 'date',
        'isaktif' => 'boolean',
    ];

    /**
     * Get all periode BANPT
     */
    public static function getAllPeriode()
    {
        try {
            return self::all();
        } catch (\Exception $e) {
            return collect([]);
        }
    }

    /**
     * Get periode by ID
     */
    public static function getPeriodeById($periodebanpt)
    {
        return self::where('periodebanpt', $periodebanpt)->first();
    }

    /**
     * Get active periode
     */
    public static function getActivePeriode()
    {
        return self::where('isaktif', true)->first();
    }

    /**
     * Create new periode
     */
    public static function createPeriode($data)
    {
        $periodebanpt = $data['tahun'] . $data['semester'];
        $data['periodebanpt'] = $periodebanpt;
        return self::create($data);
    }

    /**
     * Update periode
     */
    public static function updatePeriode($periodebanpt, $data)
    {
        $periode = self::getPeriodeById($periodebanpt);
        if ($periode) {
            $periode->update($data);
            return $periode;
        }
        return null;
    }

    /**
     * Delete periode
     */
    public static function deletePeriode($periodebanpt)
    {
        return self::where('periodebanpt', $periodebanpt)->delete();
    }

    /**
     * Get periode settings
     */
    public function settings()
    {
        return $this->hasMany(SettingBorangUI::class, 'periodebanpt', 'periodebanpt');
    }
}

