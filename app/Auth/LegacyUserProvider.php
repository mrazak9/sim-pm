<?php

namespace App\Auth;

use App\Models\LegacyUser;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;

class LegacyUserProvider implements UserProvider
{
    /**
     * Retrieve a user by their unique identifier.
     */
    public function retrieveById($identifier): ?Authenticatable
    {
        return LegacyUser::where('userid', $identifier)->first();
    }

    /**
     * Retrieve a user by their unique identifier and "remember me" token.
     */
    public function retrieveByToken($identifier, $token): ?Authenticatable
    {
        // Legacy tidak support remember token
        return null;
    }

    /**
     * Update the "remember me" token for the given user in storage.
     */
    public function updateRememberToken(Authenticatable $user, $token): void
    {
        // Legacy tidak support remember token
    }

    /**
     * Retrieve a user by the given credentials.
     */
    public function retrieveByCredentials(array $credentials): ?Authenticatable
    {
        if (empty($credentials)) {
            return null;
        }

        // Cari user berdasarkan email atau username
        $query = LegacyUser::query();

        if (isset($credentials['email'])) {
            // Coba cari by email dulu
            $user = $query->where('email', $credentials['email'])->first();

            // Jika tidak ketemu, coba by username (NIP)
            if (!$user) {
                $user = LegacyUser::where('username', $credentials['email'])->first();
            }

            return $user;
        }

        if (isset($credentials['username'])) {
            return $query->where('username', $credentials['username'])->first();
        }

        return null;
    }

    /**
     * Validate a user against the given credentials.
     */
    public function validateCredentials(Authenticatable $user, array $credentials): bool
    {
        if (!isset($credentials['password'])) {
            return false;
        }

        // Gunakan MD5 untuk verifikasi password legacy
        /** @var LegacyUser $user */
        return $user->verifyPassword($credentials['password']);
    }

    /**
     * Rehash the user's password if required and supported.
     */
    public function rehashPasswordIfRequired(Authenticatable $user, array $credentials, bool $force = false): void
    {
        // Legacy tidak support rehash (MD5 fixed)
    }
}
