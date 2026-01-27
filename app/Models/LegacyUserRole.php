<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegacyUserRole extends Model
{
    // Gunakan koneksi legacy
    protected $connection = 'simmutu';

    // Gunakan tabel dari database lama dengan schema
    protected $table = 'gate.sc_userrole';

    // Tidak ada single primary key (composite key)
    protected $primaryKey = null;
    public $incrementing = false;

    // Tidak ada timestamps standar Laravel
    public $timestamps = false;

    // Field yang bisa diisi
    protected $fillable = [
        'kodeunit',
        'koderole',
        'userid',
    ];

    // Casts
    protected $casts = [
        'userid' => 'integer',
    ];

    // ==========================================
    // RELATIONSHIPS
    // ==========================================

    /**
     * Get user
     */
    public function user()
    {
        return $this->belongsTo(LegacyUser::class, 'userid', 'userid');
    }

    /**
     * Get role
     */
    public function role()
    {
        return $this->belongsTo(LegacyRole::class, 'koderole', 'koderole');
    }

    /**
     * Get unit kerja
     */
    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'kodeunit', 'kodeunit');
    }

    // ==========================================
    // SCOPES
    // ==========================================

    public function scopeByUser($query, $userId)
    {
        return $query->where('userid', $userId);
    }

    public function scopeByRole($query, $roleCode)
    {
        return $query->where('koderole', $roleCode);
    }

    public function scopeByUnit($query, $unitCode)
    {
        return $query->where('kodeunit', $unitCode);
    }
}

