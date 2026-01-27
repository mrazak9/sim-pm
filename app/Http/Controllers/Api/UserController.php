<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LegacyUser;
use App\Models\LegacyRole;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * Default relations to load for user
     */
    private const USER_RELATIONS = ['userRoles.role', 'userRoles.unitKerja'];
    /**
     * Get all users from legacy database
     */
    public function index(Request $request)
    {
        try {
            $query = LegacyUser::with(self::USER_RELATIONS);

            // Filter by is_active (legacy: isactive = 1 or 0)
            if ($request->has('is_active')) {
                $isActive = filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN);
                $query->where('isactive', $isActive ? 1 : 0);
            }

            // Filter by role (legacy role code)
            if ($request->has('role') && $request->role) {
                $roleCode = $request->role;
                $query->whereHas('userRoles', function ($q) use ($roleCode) {
                    $q->where('koderole', $roleCode);
                });
            }

            // Filter by unit kerja
            if ($request->has('unit_kerja_id') && $request->unit_kerja_id) {
                $unitCode = $request->unit_kerja_id;
                $query->whereHas('userRoles', function ($q) use ($unitCode) {
                    $q->where('kodeunit', $unitCode);
                });
            }

            // Search by name, email, or username
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('userdesc', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%")
                        ->orWhere('username', 'LIKE', "%{$search}%");
                });
            }

            $users = $query->orderBy('userdesc')->paginate($request->get('per_page', 15));

            // Format response untuk compatibility dengan frontend
            $formattedUsers = collect($users->items())->map(function ($user) {
                return $this->formatUserResponse($user);
            });

            return response()->json([
                'success' => true,
                'data' => $formattedUsers,
                'meta' => [
                    'current_page' => $users->currentPage(),
                    'last_page' => $users->lastPage(),
                    'per_page' => $users->perPage(),
                    'total' => $users->total(),
                    'from' => $users->firstItem(),
                    'to' => $users->lastItem(),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch users', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data user',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Create new user in legacy database
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'username' => 'required|string|max:50',
                'name' => 'required|string|max:255',
                'email' => 'nullable|email|max:100',
                'password' => 'required|string|min:6',
                'is_active' => 'boolean',
                'roles' => 'nullable|array',
                'roles.*' => 'string',
            ]);

            // Check if username already exists
            $existingUser = LegacyUser::where('username', $request->username)->first();
            if ($existingUser) {
                return response()->json([
                    'success' => false,
                    'message' => 'Username sudah digunakan',
                ], 422);
            }

            // Create user dengan MD5 password (legacy format)
            $user = new LegacyUser();
            $user->username = $request->username;
            $user->userdesc = $request->name;
            $user->email = $request->email ?? '';
            $user->password = md5($request->password); // Legacy uses MD5
            $user->isactive = $request->is_active ?? true ? 1 : 0;
            $user->hints = '';
            $user->isuseldap = 'N';
            $user->save();

            // Assign roles if provided
            if ($request->has('roles') && !empty($request->roles)) {
                $this->syncUserRoles($user->userid, $request->roles, $request->unit_code ?? '10110000');
            }

            // Reload user with roles and unit kerja
            $user = LegacyUser::with(self::USER_RELATIONS)->where('userid', $user->userid)->first();

            Log::info('User created successfully', ['userid' => $user->userid, 'username' => $user->username]);

            return response()->json([
                'success' => true,
                'message' => 'User berhasil dibuat',
                'data' => $this->formatUserResponse($user),
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Failed to create user', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat user',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get single user from legacy database
     */
    public function show(string $id)
    {
        try {
            $user = LegacyUser::with(self::USER_RELATIONS)->where('userid', $id)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $this->formatUserResponse($user),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch user', ['id' => $id, 'error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data user',
            ], 500);
        }
    }

    /**
     * Update user in legacy database
     */
    public function update(Request $request, string $id)
    {
        try {
            $user = LegacyUser::where('userid', $id)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak ditemukan',
                ], 404);
            }

            $request->validate([
                'username' => 'sometimes|string|max:50',
                'name' => 'sometimes|string|max:255',
                'email' => 'nullable|email|max:100',
                'password' => 'nullable|string|min:6',
                'is_active' => 'boolean',
                'roles' => 'nullable|array',
                'roles.*' => 'string',
            ]);

            // Check if username already exists (exclude current user)
            if ($request->has('username') && $request->username !== $user->username) {
                $existingUser = LegacyUser::where('username', $request->username)
                    ->where('userid', '!=', $id)
                    ->first();
                if ($existingUser) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Username sudah digunakan',
                    ], 422);
                }
            }

            // Update fields
            if ($request->has('username')) {
                $user->username = $request->username;
            }
            if ($request->has('name')) {
                $user->userdesc = $request->name;
            }
            if ($request->has('email')) {
                $user->email = $request->email ?? '';
            }
            if ($request->filled('password')) {
                $user->password = md5($request->password); // Legacy uses MD5
            }
            if ($request->has('is_active')) {
                $user->isactive = $request->is_active ? 1 : 0;
            }

            $user->save();

            // Update roles if provided
            if ($request->has('roles')) {
                $this->syncUserRoles($user->userid, $request->roles, $request->unit_code ?? '10110000');
            }

            // Reload user with roles and unit kerja
            $user = LegacyUser::with(self::USER_RELATIONS)->where('userid', $user->userid)->first();

            Log::info('User updated successfully', ['userid' => $user->userid]);

            return response()->json([
                'success' => true,
                'message' => 'User berhasil diupdate',
                'data' => $this->formatUserResponse($user),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Failed to update user', ['id' => $id, 'error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate user',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Delete user from legacy database
     */
    public function destroy(string $id)
    {
        try {
            $user = LegacyUser::where('userid', $id)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak ditemukan',
                ], 404);
            }

            // Delete user roles first
            \App\Models\LegacyUserRole::where('userid', $id)->delete();

            // Delete user
            $user->delete();

            Log::info('User deleted successfully', ['userid' => $id]);

            return response()->json([
                'success' => true,
                'message' => 'User berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to delete user', ['id' => $id, 'error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus user',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Assign roles to user in legacy database
     */
    public function assignRoles(Request $request, string $id)
    {
        try {
            $user = LegacyUser::where('userid', $id)->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak ditemukan',
                ], 404);
            }

            $request->validate([
                'roles' => 'required|array',
                'roles.*' => 'string',
                'unit_code' => 'nullable|string',
            ]);

            $this->syncUserRoles($user->userid, $request->roles, $request->unit_code ?? '10110000');

            // Reload user with roles and unit kerja
            $user = LegacyUser::with(self::USER_RELATIONS)->where('userid', $user->userid)->first();

            Log::info('User roles assigned successfully', ['userid' => $id, 'roles' => $request->roles]);

            return response()->json([
                'success' => true,
                'message' => 'Roles berhasil diassign',
                'data' => $this->formatUserResponse($user),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Failed to assign roles', ['id' => $id, 'error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengassign roles',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Assign permissions - Not supported in legacy (roles only)
     */
    public function assignPermissions(Request $request, string $id)
    {
        return response()->json([
            'success' => false,
            'message' => 'Legacy system hanya mendukung roles, bukan permissions individual.',
        ], 400);
    }

    /**
     * Sync user roles in legacy database
     */
    private function syncUserRoles(int $userId, array $roles, string $unitCode = '10110000'): void
    {
        // Delete existing roles for this user
        \App\Models\LegacyUserRole::where('userid', $userId)->delete();

        // Insert new roles
        foreach ($roles as $roleCode) {
            // Verify role exists
            $role = LegacyRole::where('koderole', $roleCode)->first();
            if ($role) {
                $userRole = new \App\Models\LegacyUserRole();
                $userRole->setConnection('simmutu');
                $userRole->userid = $userId;
                $userRole->koderole = $roleCode;
                $userRole->kodeunit = $unitCode;
                $userRole->save();
            }
        }
    }

    /**
     * Get user statistics from legacy database
     */
    public function statistics()
    {
        try {
            $totalUsers = LegacyUser::count();
            $activeUsers = LegacyUser::where('isactive', 1)->count();
            $inactiveUsers = LegacyUser::where('isactive', 0)->count();
            $totalRoles = LegacyRole::count();

            return response()->json([
                'success' => true,
                'data' => [
                    'total_users' => $totalUsers,
                    'active_users' => $activeUsers,
                    'inactive_users' => $inactiveUsers,
                    'total_roles' => $totalRoles,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch user statistics', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil statistik user',
            ], 500);
        }
    }

    /**
     * Get all legacy roles for dropdown
     */
    public function roles()
    {
        try {
            $roles = LegacyRole::orderBy('namarole')->get()->map(function ($role) {
                return [
                    'id' => $role->koderole,
                    'name' => $role->koderole,
                    'display_name' => $role->namarole,
                    'label' => $role->namarole . ' (' . $role->koderole . ')',
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $roles,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch roles', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data roles',
            ], 500);
        }
    }

    /**
     * Get all unit kerja for dropdown (from legacy)
     */
    public function unitKerjas()
    {
        try {
            $units = UnitKerja::orderBy('namaunit')->get()->map(function ($unit) {
                return [
                    'id' => $unit->kodeunit,
                    'kodeunit' => $unit->kodeunit,
                    'namaunit' => $unit->namaunit,
                    'kode_unit' => $unit->kode_unit,
                    'nama_unit' => $unit->nama_unit,
                    'label' => $unit->namaunit,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $units,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch unit kerjas', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data unit kerja',
            ], 500);
        }
    }

    /**
     * Format user response untuk frontend compatibility
     */
    private function formatUserResponse(LegacyUser $user): array
    {
        // Get legacy roles with unit kerja info
        $legacyRoles = $user->userRoles->map(function ($ur) {
            return [
                'id' => $ur->koderole,
                'name' => $ur->koderole,
                'display_name' => $ur->role?->namarole ?? $ur->koderole,
                'unit_code' => $ur->kodeunit,
                'unit_name' => $ur->unitKerja?->namaunit ?? null,
            ];
        })->unique('id')->values();

        // Get unique unit kerja dari user roles
        $unitKerjas = $user->userRoles->map(function ($ur) {
            if ($ur->unitKerja) {
                return [
                    'id' => $ur->unitKerja->kodeunit,
                    'kodeunit' => $ur->unitKerja->kodeunit,
                    'namaunit' => $ur->unitKerja->namaunit,
                    'kode_unit' => $ur->unitKerja->kode_unit,
                    'nama_unit' => $ur->unitKerja->nama_unit,
                ];
            }
            return null;
        })->filter()->unique('id')->values();

        // Get primary unit kerja (first one)
        $primaryUnit = $unitKerjas->first();
        $primaryUnitId = $user->userRoles->first()?->kodeunit;

        // Map to Spatie-like roles
        $mappedRoles = $user->getMappedRoles();
        $spatieRoles = collect($mappedRoles)->map(function ($role) {
            return [
                'id' => $role,
                'name' => $role,
            ];
        });

        return [
            'id' => $user->userid,
            'userid' => $user->userid,
            'name' => $user->name,
            'userdesc' => $user->userdesc,
            'email' => $user->email,
            'nip' => $user->nip,
            'username' => $user->username,
            'nidn' => null, // Tidak ada di legacy
            'phone' => null, // Tidak ada di legacy
            'address' => null, // Tidak ada di legacy
            'is_active' => $user->is_active,
            'isactive' => $user->isactive,
            'last_login_at' => $user->lastlogintime?->format('Y-m-d H:i:s'),
            'last_login_ip' => $user->lastloginip,
            'pegawai_id' => $user->pegawai_id,
            'use_ldap' => $user->use_ldap,
            'unit_kerja_id' => $primaryUnitId,
            'jabatan_id' => null, // Tidak ada di legacy
            'unit_kerja' => $primaryUnit,
            'unit_kerjas' => $unitKerjas, // All unit kerja user has roles in
            'jabatan' => null,
            'roles' => $spatieRoles,
            'legacy_roles' => $legacyRoles,
            'permissions' => [],
            'created_at' => null,
            'updated_at' => $user->t_updatetime ?? null,
        ];
    }
}

