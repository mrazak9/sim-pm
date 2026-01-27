<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LegacyUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Register a new user
     * NOTE: Disabled untuk legacy integration - user harus dibuat di sistem legacy
     */
    public function register(Request $request)
    {
        return response()->json([
            'success' => false,
            'message' => 'Registration is disabled. Please contact administrator.',
        ], 403);
    }

    /**
     * @OA\Post(
     *     path="/api/login",
     *     tags={"Authentication"},
     *     summary="Login user",
     *     description="Login menggunakan email/username dan password",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email","password"},
     *             @OA\Property(property="email", type="string", example="admin@example.com", description="Email atau username"),
     *             @OA\Property(property="password", type="string", format="password", example="password123")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Login berhasil",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Login berhasil"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="user", ref="#/components/schemas/User"),
     *                 @OA\Property(property="token", type="string", example="1|abcdefghijklmnopqrstuvwxyz")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(ref="#/components/schemas/ValidationErrorResponse")
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server error",
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     )
     * )
     *
     * Login user menggunakan legacy database
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string', // Bisa email atau NIP/username
            'password' => 'required|string',
        ]);

        try {
            // Cari user di legacy database
            $user = LegacyUser::where('email', $request->email)
                ->orWhere('username', $request->email)
                ->first();

            if (!$user) {
                throw ValidationException::withMessages([
                    'email' => ['User tidak ditemukan.'],
                ]);
            }

            // Check if user is active
            if (!$user->is_active) {
                throw ValidationException::withMessages([
                    'email' => ['Akun Anda tidak aktif. Silakan hubungi administrator.'],
                ]);
            }

            // Verify password dengan MD5
            if (!$user->verifyPassword($request->password)) {
                throw ValidationException::withMessages([
                    'email' => ['Password salah.'],
                ]);
            }

            // Delete old tokens (dari PostgreSQL, bukan legacy)
            \Laravel\Sanctum\PersonalAccessToken::where('tokenable_type', LegacyUser::class)
                ->where('tokenable_id', $user->getKey())
                ->delete();

            // Create new token
            $token = $user->createToken('auth_token')->plainTextToken;

            // Update last login info
            try {
                DB::connection('simmutu')->table('gate.sc_user')
                    ->where('userid', $user->userid)
                    ->update([
                        'lastlogintime' => now(),
                        'lastloginip' => $request->ip(),
                    ]);
            } catch (\Exception $e) {
                // Log error tapi jangan gagalkan login
                Log::warning('Failed to update last login info', [
                    'userid' => $user->userid,
                    'error' => $e->getMessage()
                ]);
            }

            // Get user roles dari legacy
            $legacyRoles = $user->getRoleCodes();
            $mappedRoles = $user->getMappedRoles();

            Log::info('User logged in successfully', [
                'userid' => $user->userid,
                'username' => $user->username,
                'ip' => $request->ip()
            ]);

            // Format user data dengan roles dan permissions
            $userData = $this->formatUserResponse($user);
            $permissions = $this->getPermissionsForRoles($mappedRoles);

            // Add roles dan permissions ke user object dengan display name
            $userData['roles'] = array_map(function ($role) {
                return [
                    'name' => $this->getRoleDisplayName($role),
                    'code' => $role,
                ];
            }, $mappedRoles);
            $userData['permissions'] = array_map(function ($permission) {
                return ['name' => $permission];
            }, $permissions);
            $userData['legacy_roles'] = $legacyRoles;

            return response()->json([
                'success' => true,
                'message' => 'Login berhasil',
                'data' => [
                    'user' => $userData,
                    'token' => $token,
                ],
            ]);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('Login failed', [
                'email' => $request->email,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Login gagal. Silakan coba lagi.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/logout",
     *     tags={"Authentication"},
     *     summary="Logout user",
     *     description="Logout dan hapus token autentikasi",
     *     security={{"sanctum":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Logout berhasil",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Logout berhasil")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized",
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     )
     * )
     *
     * Logout user
     */
    public function logout(Request $request)
    {
        try {
            $user = $request->user();

            if ($user) {
                $user->currentAccessToken()->delete();

                Log::info('User logged out', [
                    'userid' => $user->userid ?? $user->id,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Logout berhasil',
            ]);
        } catch (\Exception $e) {
            Log::error('Logout failed', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Logout gagal',
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/me",
     *     tags={"Authentication"},
     *     summary="Get authenticated user",
     *     description="Mendapatkan informasi user yang sedang login",
     *     security={{"sanctum":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", ref="#/components/schemas/User")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized",
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     )
     * )
     *
     * Get authenticated user
     */
    public function me(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 401);
            }

            // Get roles
            $legacyRoles = [];
            $mappedRoles = [];

            if ($user instanceof LegacyUser) {
                $legacyRoles = $user->getRoleCodes();
                $mappedRoles = $user->getMappedRoles();
            }

            // Format user data dengan roles dan permissions
            $userData = $this->formatUserResponse($user);
            $permissions = $this->getPermissionsForRoles($mappedRoles);

            // Add roles dan permissions ke user object dengan display name
            $userData['roles'] = array_map(function ($role) {
                return [
                    'name' => $this->getRoleDisplayName($role),
                    'code' => $role,
                ];
            }, $mappedRoles);
            $userData['permissions'] = array_map(function ($permission) {
                return ['name' => $permission];
            }, $permissions);
            $userData['legacy_roles'] = $legacyRoles;

            return response()->json([
                'success' => true,
                'data' => $userData,
            ]);
        } catch (\Exception $e) {
            Log::error('Get user info failed', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data user',
            ], 500);
        }
    }

    /**
     * Format user response untuk frontend compatibility
     */
    private function formatUserResponse($user): array
    {
        if ($user instanceof LegacyUser) {
            return [
                'id' => $user->userid,
                'userid' => $user->userid,
                'name' => $user->name,
                'userdesc' => $user->userdesc,
                'email' => $user->email,
                'nip' => $user->nip,
                'username' => $user->username,
                'is_active' => $user->is_active,
                'last_login_at' => $user->lastlogintime ? $user->lastlogintime->format('Y-m-d H:i:s') : null,
                'last_login_ip' => $user->lastloginip,
                'pegawai_id' => $user->pegawai_id,
                'use_ldap' => $user->use_ldap,
            ];
        }

        // Fallback untuk User model lama
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'nip' => $user->nip ?? null,
            'is_active' => $user->is_active ?? true,
        ];
    }

    /**
     * Get permissions berdasarkan roles
     */
    private function getPermissionsForRoles(array $roles): array
    {
        $permissions = [];

        // Map roles ke permissions
        $rolePermissions = [
            'super-admin' => ['*'],
            'admin' => [
                'manage-users',
                'manage-roles',
                'manage-master-data',
                'view-reports',
                'manage-documents',
            ],
            'unit-head' => [
                'view-dashboard',
                'manage-unit-data',
                'approve-documents',
                'view-reports',
            ],
            'auditor' => [
                'view-dashboard',
                'manage-audit',
                'view-reports',
            ],
            'staff' => [
                'view-dashboard',
                'create-documents',
                'edit-own-documents',
            ],
            'user' => [
                'view-dashboard',
                'view-own-data',
            ],
        ];

        foreach ($roles as $role) {
            if (isset($rolePermissions[$role])) {
                $permissions = array_merge($permissions, $rolePermissions[$role]);
            }
        }

        return array_unique($permissions);
    }

    /**
     * @OA\Post(
     *     path="/api/auth/change-password",
     *     tags={"Authentication"},
     *     summary="Change password",
     *     description="Mengubah password user yang sedang login",
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"old_password","new_password"},
     *             @OA\Property(property="old_password", type="string", format="password", example="oldpassword123"),
     *             @OA\Property(property="new_password", type="string", format="password", example="newpassword123")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Password berhasil diubah",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Password berhasil diubah")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(ref="#/components/schemas/ValidationErrorResponse")
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized",
     *         @OA\JsonContent(ref="#/components/schemas/ErrorResponse")
     *     )
     * )
     *
     * Change password
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required|string',
            'new_password' => 'required|string|min:6',
        ]);

        try {
            $user = $request->user();

            // Verify old password
            if (!$user->verifyPassword($request->old_password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password lama tidak sesuai',
                ], 422);
            }

            // Update password dengan MD5 (sesuai legacy system)
            DB::connection('simmutu')->table('gate.sc_user')
                ->where('userid', $user->userid)
                ->update([
                    'password' => md5($request->new_password),
                    't_updatetime' => now(),
                    't_updateip' => $request->ip(),
                ]);

            Log::info('User changed password', [
                'userid' => $user->userid,
                'ip' => $request->ip(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Password berhasil diubah',
            ]);
        } catch (\Exception $e) {
            Log::error('Change password failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah password',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get role display name
     */
    private function getRoleDisplayName(string $roleCode): string
    {
        $roleNames = [
            'super-admin' => 'Super Administrator',
            'admin' => 'Administrator',
            'unit-head' => 'Kepala Unit',
            'auditor' => 'Auditor',
            'staff' => 'Staff',
            'user' => 'User',
        ];

        return $roleNames[$roleCode] ?? ucwords(str_replace('-', ' ', $roleCode));
    }
}

