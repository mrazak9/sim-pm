<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ScModul;
use App\Models\LegacyUser;
use App\Models\LegacyUserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ModuleAccessController extends Controller
{
    /**
     * Get menu data - all accessible modules with roles for current user
     */
    public function getMenu(Request $request)
    {
        try {
            $user = $request->user();

            // Get user's roles with unit context from legacy database
            $userRoles = LegacyUserRole::where('userid', $user->userid)
                ->with(['role', 'unitKerja'])
                ->get();

            // Get all modules from legacy database
            $allModules = ScModul::ordered()->get();

            // Group roles by module (using kodemodul from role or default to all modules)
            $modules = $allModules->map(function ($module) use ($userRoles) {
                // Get roles for this module
                // For now, we'll show all user's roles for each module
                // You can add module-specific filtering if needed
                $moduleRoles = $userRoles->map(function ($ur) {
                    return [
                        'role_code' => $ur->koderole,
                        'role_name' => $ur->role ? $ur->role->namarole : $ur->koderole,
                        'unit_code' => $ur->kodeunit,
                        'unit_name' => $ur->unitKerja ? $ur->unitKerja->namaunit : null,
                        'unit_kerja_id' => $ur->unitKerja ? $ur->unitKerja->kodeunit : null,
                    ];
                });

                // Only include modules where user has at least one role
                if ($moduleRoles->isEmpty()) {
                    return null;
                }

                return [
                    'code' => $module->kodemodul,
                    'name' => $module->namamodul,
                    'url' => '/' . strtolower($module->kodemodul), // Generate URL from module code (e.g., /mutu)
                    'icon' => '📋', // Default icon
                    'description' => $module->namamodul,
                    'roles' => $moduleRoles,
                ];
            })
                ->filter() // Remove null entries
                ->values();

            return response()->json([
                'success' => true,
                'data' => [
                    'user' => [
                        'id' => $user->userid,
                        'name' => $user->userdesc,
                        'email' => $user->email,
                    ],
                    'modules' => $modules,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to load menu', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat menu',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Access a module with specific role and unit
     */
    public function accessModule(Request $request)
    {
        $request->validate([
            'module_code' => 'required|string',
            'role_code' => 'required|string',
            'unit_kerja_id' => 'nullable|string',
        ]);

        try {
            $user = $request->user();

            // Find module from legacy database
            $module = ScModul::where('kodemodul', $request->module_code)
                ->firstOrFail();

            // Verify user has access to this module-role-unit combination
            $access = LegacyUserRole::where('userid', $user->userid)
                ->where('koderole', $request->role_code)
                ->when($request->unit_kerja_id, function ($query) use ($request) {
                    return $query->where('kodeunit', $request->unit_kerja_id);
                })
                ->firstOrFail();

            // Create session token
            $sessionToken = Str::random(64);

            // Store in session (for traditional session-based apps)
            session([
                'module_code' => $module->kodemodul,
                'role_code' => $request->role_code,
                'unit_kerja_id' => $request->unit_kerja_id,
                'session_token' => $sessionToken,
            ]);

            Log::info('User accessed module', [
                'user_id' => $user->userid,
                'module' => $module->kodemodul,
                'role' => $request->role_code,
                'unit_kerja_id' => $request->unit_kerja_id,
            ]);

            // Generate redirect URL
            $redirectUrl = '/' . strtolower($module->kodemodul);

            return response()->json([
                'success' => true,
                'message' => 'Akses modul berhasil',
                'data' => [
                    'redirect_url' => $redirectUrl,
                    'session_token' => $sessionToken,
                    'module' => [
                        'code' => $module->kodemodul,
                        'name' => $module->namamodul,
                    ],
                    'role' => [
                        'code' => $request->role_code,
                        'name' => ($access->role ? $access->role->namarole : $request->role_code),
                    ],
                    'unit_kerja_id' => $request->unit_kerja_id,
                ],
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Anda tidak memiliki hak akses ke modul ini.',
            ], 403);
        } catch (\Exception $e) {
            Log::error('Failed to access module', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengakses modul',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get current session info
     */
    public function getCurrentSession(Request $request)
    {
        try {
            $user = $request->user();
            $sessionToken = $request->header('X-Session-Token');
            if (!$sessionToken) {
                $sessionToken = session('session_token');
            }

            if (!$sessionToken) {
                return response()->json([
                    'success' => false,
                    'message' => 'No active session',
                ], 404);
            }

            $moduleCode = session('module_code');
            $roleCode = session('role_code');
            $unitKerjaId = session('unit_kerja_id');

            if (!$moduleCode || !$roleCode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Session not found',
                ], 404);
            }

            // Get module info
            $module = ScModul::where('kodemodul', $moduleCode)->first();

            // Get role info
            $userRole = LegacyUserRole::where('userid', $user->userid)
                ->where('koderole', $roleCode)
                ->when($unitKerjaId, function ($query) use ($unitKerjaId) {
                    return $query->where('kodeunit', $unitKerjaId);
                })
                ->with(['role', 'unitKerja'])
                ->first();

            return response()->json([
                'success' => true,
                'data' => [
                    'module' => [
                        'code' => $module ? $module->kodemodul : null,
                        'name' => $module ? $module->namamodul : null,
                    ],
                    'role' => [
                        'code' => $roleCode,
                        'name' => ($userRole && $userRole->role) ? $userRole->role->namarole : $roleCode,
                    ],
                    'unit_kerja' => ($userRole && $userRole->unitKerja) ? [
                        'id' => $userRole->unitKerja->kodeunit,
                        'kode' => $userRole->unitKerja->kodeunit,
                        'nama' => $userRole->unitKerja->namaunit,
                    ] : null,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get current session', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil informasi sesi',
            ], 500);
        }
    }

    /**
     * Switch module/role without logging out
     */
    public function switchContext(Request $request)
    {
        return $this->accessModule($request);
    }

    /**
     * End current session
     */
    public function endSession(Request $request)
    {
        try {
            session()->forget(['module_code', 'role_code', 'unit_kerja_id', 'session_token']);

            return response()->json([
                'success' => true,
                'message' => 'Sesi berhasil diakhiri',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to end session', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengakhiri sesi',
            ], 500);
        }
    }
}
