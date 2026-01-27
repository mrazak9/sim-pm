<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegacyRole extends Model
{
    // Gunakan koneksi legacy
    protected $connection = 'simmutu';

    // Gunakan tabel dari database lama dengan schema
    protected $table = 'gate.sc_role';

    // Primary key dari tabel lama
    protected $primaryKey = 'koderole';

    // Primary key bukan auto-increment
    public $incrementing = false;

    // Primary key adalah string
    protected $keyType = 'string';

    // Tidak ada timestamps standar Laravel
    public $timestamps = false;

    // Field yang bisa diisi
    protected $fillable = [
        'koderole',
        'namarole',
    ];

    // ==========================================
    // ACCESSORS untuk compatibility
    // ==========================================

    public function getIdAttribute()
    {
        return $this->attributes['koderole'] ?? null;
    }

    public function getNameAttribute()
    {
        return $this->attributes['koderole'] ?? null;
    }

    public function getDisplayNameAttribute()
    {
        return $this->attributes['namarole'] ?? null;
    }

    // ==========================================
    // RELATIONSHIPS
    // ==========================================

    /**
     * Get users yang memiliki role ini
     */
    public function users()
    {
        return $this->belongsToMany(
            LegacyUser::class,
            'gate.sc_userrole',
            'koderole',
            'userid',
            'koderole',
            'userid'
        );
    }

    /**
     * Get user roles
     */
    public function userRoles()
    {
        return $this->hasMany(LegacyUserRole::class, 'koderole', 'koderole');
    }

    // ==========================================
    // SCOPES
    // ==========================================

    public function scopeByCode($query, $code)
    {
        return $query->where('koderole', $code);
    }

    // ==========================================
    // HELPER METHODS
    // ==========================================

    /**
     * Map ke Spatie role name
     */
    public function getMappedSpatieRole(): string
    {
        $roleMapping = [
            'A' => 'admin',
            'AUS' => 'admin',
            'PP' => 'unit-head',
            'KPR' => 'unit-head',
            'TU' => 'staff',
            'PF' => 'staff',
            'KU' => 'staff',
        ];

        return $roleMapping[$this->koderole] ?? 'user';
    }
}

