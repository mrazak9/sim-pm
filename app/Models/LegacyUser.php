<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Sanctum\NewAccessToken;
use Illuminate\Support\Str;

class LegacyUser extends Authenticatable
{
    use HasApiTokens {
        createToken as parentCreateToken;
        tokens as parentTokens;
    }
    use Notifiable;

    // Gunakan koneksi legacy untuk data user
    protected $connection = 'simmutu';

    /**
     * Override tokens relationship untuk menggunakan koneksi default (PostgreSQL)
     */
    public function tokens()
    {
        // Gunakan model PersonalAccessToken dengan koneksi default
        return $this->morphMany(
            \Laravel\Sanctum\PersonalAccessToken::class,
            'tokenable'
        );
    }

    /**
     * Override createToken untuk memastikan token disimpan di database default
     */
    public function createToken(string $name, array $abilities = ['*'], ?\DateTimeInterface $expiresAt = null): NewAccessToken
    {
        $plainTextToken = sprintf(
            '%s%s%s',
            config('sanctum.token_prefix', ''),
            $tokenEntropy = Str::random(40),
            hash('crc32b', $tokenEntropy)
        );

        // Simpan token ke database default (PostgreSQL)
        $token = new \Laravel\Sanctum\PersonalAccessToken();
        $token->setConnection(config('database.default'));
        $token->tokenable_type = static::class;
        $token->tokenable_id = $this->getKey();
        $token->name = $name;
        $token->token = hash('sha256', $plainTextToken);
        $token->abilities = $abilities;
        $token->expires_at = $expiresAt;
        $token->save();

        return new NewAccessToken($token, $token->getKey() . '|' . $plainTextToken);
    }

    // Gunakan tabel dari database lama dengan schema
    protected $table = 'gate.sc_user';

    // Primary key dari tabel lama
    protected $primaryKey = 'userid';

    // Primary key adalah integer
    public $incrementing = true;
    protected $keyType = 'int';

    // Tidak ada timestamps standar Laravel
    public $timestamps = false;

    // Field yang bisa diisi
    protected $fillable = [
        'username',
        'userdesc',
        'password',
        'email',
        'hints',
        'isactive',
        'lastlogintime',
        'lastloginip',
        'idpegawai',
        'isuseldap',
    ];

    // Field yang disembunyikan
    protected $hidden = [
        'password',
        'hints',
        'hintsrand',
    ];

    // Casts
    protected $casts = [
        'isactive' => 'integer',
        'userid' => 'integer',
        'idpegawai' => 'integer',
        'lastlogintime' => 'datetime',
    ];

    // ==========================================
    // ACCESSORS untuk compatibility
    // ==========================================

    public function getIdAttribute()
    {
        return $this->attributes['userid'] ?? null;
    }

    public function getNameAttribute()
    {
        return $this->attributes['userdesc'] ?? null;
    }

    public function getNipAttribute()
    {
        return $this->attributes['username'] ?? null;
    }

    public function getIsActiveAttribute()
    {
        return ($this->attributes['isactive'] ?? 0) == 1;
    }

    public function getLastLoginAtAttribute()
    {
        return $this->attributes['lastlogintime'] ?? null;
    }

    public function getLastLoginIpAttribute()
    {
        return $this->attributes['lastloginip'] ?? null;
    }

    public function getPegawaiIdAttribute()
    {
        return $this->attributes['idpegawai'] ?? null;
    }

    public function getUseLdapAttribute()
    {
        return ($this->attributes['isuseldap'] ?? 'N') === 'Y';
    }

    // ==========================================
    // AUTH IDENTIFIER
    // ==========================================

    /**
     * Get the name of the unique identifier for the user.
     */
    public function getAuthIdentifierName()
    {
        return 'userid';
    }

    /**
     * Get the unique identifier for the user.
     */
    public function getAuthIdentifier()
    {
        return $this->userid;
    }

    /**
     * Get the password for the user.
     */
    public function getAuthPassword()
    {
        return $this->password;
    }

    /**
     * Get the token value for the "remember me" session.
     */
    public function getRememberToken()
    {
        return null; // Legacy tidak support remember token
    }

    /**
     * Set the token value for the "remember me" session.
     */
    public function setRememberToken($value)
    {
        // Legacy tidak support remember token
    }

    /**
     * Get the column name for the "remember me" token.
     */
    public function getRememberTokenName()
    {
        return null;
    }

    // ==========================================
    // CUSTOM PASSWORD VERIFICATION (MD5)
    // ==========================================

    /**
     * Verify password dengan MD5
     * Legacy menggunakan MD5 hash
     */
    public function verifyPassword(string $password): bool
    {
        return md5($password) === $this->password;
    }

    // ==========================================
    // RELATIONSHIPS
    // ==========================================

    /**
     * Get user roles dari legacy
     */
    public function legacyRoles()
    {
        return $this->belongsToMany(
            LegacyRole::class,
            'gate.sc_userrole',
            'userid',
            'koderole',
            'userid',
            'koderole'
        );
    }

    /**
     * Get user roles dengan unit context
     */
    public function userRoles()
    {
        return $this->hasMany(LegacyUserRole::class, 'userid', 'userid');
    }

    // ==========================================
    // SCOPES
    // ==========================================

    public function scopeActive($query)
    {
        return $query->where('isactive', 1);
    }

    public function scopeByUsername($query, $username)
    {
        return $query->where('username', $username);
    }

    public function scopeByEmail($query, $email)
    {
        return $query->where('email', $email);
    }

    // ==========================================
    // HELPER METHODS
    // ==========================================

    /**
     * Check if user has specific role
     */
    public function hasLegacyRole(string $roleCode): bool
    {
        return $this->userRoles()->where('koderole', $roleCode)->exists();
    }

    /**
     * Check if user has role (compatible with Spatie HasRoles)
     * Maps legacy roles to standard role names
     */
    public function hasRole($role): bool
    {
        $roles = is_array($role) ? $role : [$role];
        $mappedRoles = $this->getMappedRoles();

        foreach ($roles as $r) {
            if (in_array($r, $mappedRoles)) {
                return true;
            }
        }

        // Also check legacy role codes directly
        foreach ($roles as $r) {
            if ($this->hasLegacyRole($r)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if user has any of the given roles
     */
    public function hasAnyRole($roles): bool
    {
        return $this->hasRole($roles);
    }

    /**
     * Get all role codes for this user
     */
    public function getRoleCodes(): array
    {
        return $this->userRoles()->pluck('koderole')->unique()->toArray();
    }

    /**
     * Map legacy roles to Spatie role names
     */
    public function getMappedRoles(): array
    {
        $roleCodes = $this->getRoleCodes();
        $mappedRoles = [];

        $roleMapping = [
            'A' => 'admin',
            'AUS' => 'admin',
            'PP' => 'unit-head',
            'KPR' => 'unit-head',
            'TU' => 'staff',
            'PF' => 'staff',
            'KU' => 'staff',
        ];

        foreach ($roleCodes as $code) {
            if (isset($roleMapping[$code])) {
                $mappedRoles[] = $roleMapping[$code];
            }
        }

        // Default role jika tidak ada mapping
        if (empty($mappedRoles)) {
            $mappedRoles[] = 'user';
        }

        return array_unique($mappedRoles);
    }
}

