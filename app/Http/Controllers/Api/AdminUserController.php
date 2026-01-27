<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LegacyUser;
use App\Models\LegacyRole;
use App\Models\LegacyUserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminUserController extends Controller
{
    /**
     * Get all users with their roles
     */
    public function index(Request $request)
    {
        try {
            $query = LegacyUser::query();

            // Search
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('username', 'ilike', "%{$search}%")
                        ->orWhere('userdesc', 'ilike', "%{$search}%")
                        ->orWhere('email', 'ilike', "%{$search}%");
                });
            }

            // Filter by status
            if ($request->has('status') && $request->status !== '') {
                $query->where('isactive', $request->status);
            }

            // Sorting
            $sortBy = $request->get('sort_by', 'userid');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            // Pagination
            $perPage = $request->get('per_page', 15);
            $users = $query->paginate($perPage);

            // Load roles for each user
            $usersData = [];
            foreach ($users->items() as $user) {
                $roles = LegacyUserRole::where('userid', $user->userid)
                    ->with('role')
                    ->get()
                    ->map(function ($ur) {
                        return [
                            'koderole' => $ur->koderole,
                            'namarole' => $ur->role ? $ur->role->namarole : $ur->koderole,
                            'kodeunit' => $ur->kodeunit,
                        ];
                    })
                    ->toArray();

                $userData = $user->toArray();
                $userData['roles'] = $roles;
                $usersData[] = $userData;
            }
            return $query;
            die();
            return response()->json([
                'success' => true,
                'data' => $usersData,
                'meta' => [
                    'current_page' => $users->currentPage(),
                    'last_page' => $users->lastPage(),
                    'per_page' => $users->perPage(),
                    'total' => $users->total(),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch users',
                'error' => $e->getMessage(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ], 500);
        }
    }

    /**
     * Get single user with roles
     */
    public function show($userid)
    {
        try {
            $user = LegacyUser::find($userid);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            // Get user roles
            $roles = LegacyUserRole::where('userid', $user->userid)
                ->with('role')
                ->get()
                ->map(function ($ur) {
                    return [
                        'koderole' => $ur->koderole,
                        'namarole' => $ur->role ? $ur->role->namarole : $ur->koderole,
                        'kodeunit' => $ur->kodeunit,
                    ];
                });

            $user->roles = $roles;

            return response()->json([
                'success' => true,
                'data' => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create new user
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:50|unique:gate.sc_user,username',
            'userdesc' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'password' => 'required|string|min:6',
            'isactive' => 'required|integer|in:0,1',
        ], [
            'username.required' => 'Username harus diisi',
            'username.unique' => 'Username sudah digunakan',
            'userdesc.required' => 'Nama lengkap harus diisi',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 6 karakter',
            'isactive.required' => 'Status harus dipilih',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::connection('simmutu')->beginTransaction();

            $user = LegacyUser::create([
                'username' => $request->username,
                'userdesc' => $request->userdesc,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'isactive' => $request->isactive,
                'isuseldap' => 0,
            ]);

            DB::connection('simmutu')->commit();

            return response()->json([
                'success' => true,
                'message' => 'User berhasil ditambahkan',
                'data' => $user
            ], 201);
        } catch (\Exception $e) {
            DB::connection('simmutu')->rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update user
     */
    public function update(Request $request, $userid)
    {
        $validator = Validator::make($request->all(), [
            'userdesc' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'password' => 'nullable|string|min:6',
            'isactive' => 'required|integer|in:0,1',
        ], [
            'userdesc.required' => 'Nama lengkap harus diisi',
            'password.min' => 'Password minimal 6 karakter',
            'isactive.required' => 'Status harus dipilih',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = LegacyUser::find($userid);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            DB::connection('simmutu')->beginTransaction();

            $updateData = [
                'userdesc' => $request->userdesc,
                'email' => $request->email,
                'isactive' => $request->isactive,
            ];

            // Update password only if provided
            if ($request->filled('password')) {
                $updateData['password'] = Hash::make($request->password);
            }

            $user->update($updateData);

            DB::connection('simmutu')->commit();

            return response()->json([
                'success' => true,
                'message' => 'User berhasil diupdate',
                'data' => $user
            ]);
        } catch (\Exception $e) {
            DB::connection('simmutu')->rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete user
     */
    public function destroy($userid)
    {
        try {
            $user = LegacyUser::find($userid);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            DB::connection('simmutu')->beginTransaction();

            // Delete user roles first
            LegacyUserRole::where('userid', $userid)->delete();

            // Delete user
            $user->delete();

            DB::connection('simmutu')->commit();

            return response()->json([
                'success' => true,
                'message' => 'User berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            DB::connection('simmutu')->rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user roles
     */
    public function getUserRoles($userid)
    {
        try {
            $roles = LegacyUserRole::where('userid', $userid)
                ->with('role')
                ->get()
                ->map(function ($ur) {
                    return [
                        'id' => $ur->userid . '-' . $ur->koderole . '-' . ($ur->kodeunit ?? ''),
                        'koderole' => $ur->koderole,
                        'namarole' => $ur->role ? $ur->role->namarole : $ur->koderole,
                        'kodeunit' => $ur->kodeunit,
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $roles
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch user roles',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Assign role to user
     */
    public function assignRole(Request $request, $userid)
    {
        $validator = Validator::make($request->all(), [
            'koderole' => 'required|string|exists:gate.sc_role,koderole',
            'kodeunit' => 'nullable|string|max:10',
        ], [
            'koderole.required' => 'Role harus dipilih',
            'koderole.exists' => 'Role tidak ditemukan',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = LegacyUser::find($userid);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            // Check if role already assigned
            $exists = LegacyUserRole::where('userid', $userid)
                ->where('koderole', $request->koderole)
                ->where('kodeunit', $request->kodeunit ?? '')
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Role sudah ditambahkan ke user ini'
                ], 422);
            }

            DB::connection('simmutu')->beginTransaction();

            $userRole = new LegacyUserRole();
            $userRole->userid = $userid;
            $userRole->koderole = $request->koderole;
            $userRole->kodeunit = $request->kodeunit ?? '';
            $userRole->save();

            DB::connection('simmutu')->commit();

            // Get role name
            $role = LegacyRole::find($request->koderole);

            return response()->json([
                'success' => true,
                'message' => 'Role berhasil ditambahkan',
                'data' => [
                    'id' => $userid . '-' . $request->koderole . '-' . ($request->kodeunit ?? ''),
                    'koderole' => $request->koderole,
                    'namarole' => $role ? $role->namarole : $request->koderole,
                    'kodeunit' => $request->kodeunit,
                ]
            ]);
        } catch (\Exception $e) {
            DB::connection('simmutu')->rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to assign role',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove role from user
     */
    public function removeRole(Request $request, $userid)
    {
        $validator = Validator::make($request->all(), [
            'koderole' => 'required|string',
            'kodeunit' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::connection('simmutu')->beginTransaction();

            $deleted = LegacyUserRole::where('userid', $userid)
                ->where('koderole', $request->koderole)
                ->where('kodeunit', $request->kodeunit ?? '')
                ->delete();

            if (!$deleted) {
                DB::connection('simmutu')->rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Role assignment not found'
                ], 404);
            }

            DB::connection('simmutu')->commit();

            return response()->json([
                'success' => true,
                'message' => 'Role berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            DB::connection('simmutu')->rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove role',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get available roles for dropdown
     */
    public function getAvailableRoles()
    {
        try {
            $roles = LegacyRole::orderBy('namarole')->get();

            return response()->json([
                'success' => true,
                'data' => $roles
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch roles',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

