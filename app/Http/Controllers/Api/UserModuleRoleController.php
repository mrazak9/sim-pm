<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\User;
use App\Models\UserModuleRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserModuleRoleController extends Controller
{
    /**
     * Get all module-role assignments for a user
     */
    public function getUserRoles($userId)
    {
        try {
            $roles = UserModuleRole::where('user_id', $userId)
                ->with(['module', 'role', 'unitKerja', 'grantedBy'])
                ->get()
                ->map(function ($umr) {
                    return [
                        'id' => $umr->id,
                        'module' => [
                            'id' => $umr->module->id,
                            'code' => $umr->module->code,
                            'name' => $umr->module->name,
                        ],
                        'role' => [
                            'id' => $umr->role->id,
                            'name' => $umr->role->name,
                        ],
                        'unit_kerja' => $umr->unitKerja ? [
                            'id' => $umr->unitKerja->id,
                            'kode' => $umr->unitKerja->kode,
                            'nama' => $umr->unitKerja->nama,
                        ] : null,
                        'granted_at' => $umr->granted_at,
                        'granted_by' => $umr->grantedBy ? [
                            'id' => $umr->grantedBy->id,
                            'name' => $umr->grantedBy->name,
                        ] : null,
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $roles,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get user roles', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data role user',
            ], 500);
        }
    }

    /**
     * Assign a module-role to a user
     */
    public function assign(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'module_id' => 'required|exists:modules,id',
            'role_id' => 'required|exists:roles,id',
            'unit_kerja_id' => 'nullable|exists:unit_kerjas,id',
        ]);

        try {
            $assignment = UserModuleRole::updateOrCreate(
                [
                    'user_id' => $request->user_id,
                    'module_id' => $request->module_id,
                    'role_id' => $request->role_id,
                    'unit_kerja_id' => $request->unit_kerja_id,
                ],
                [
                    'granted_at' => now(),
                    'granted_by' => $request->user()->id,
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Role berhasil diberikan',
                'data' => $assignment,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Failed to assign role', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal memberikan role',
            ], 500);
        }
    }

    /**
     * Revoke a module-role assignment
     */
    public function revoke($id)
    {
        try {
            $assignment = UserModuleRole::findOrFail($id);
            $assignment->delete();

            return response()->json([
                'success' => true,
                'message' => 'Role berhasil dicabut',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to revoke role', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mencabut role',
            ], 500);
        }
    }

    /**
     * Bulk assign multiple module-roles to a user
     */
    public function bulkAssign(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'assignments' => 'required|array',
            'assignments.*.module_id' => 'required|exists:modules,id',
            'assignments.*.role_id' => 'required|exists:roles,id',
            'assignments.*.unit_kerja_id' => 'nullable|exists:unit_kerjas,id',
        ]);

        try {
            DB::beginTransaction();

            $created = [];
            foreach ($request->assignments as $assignment) {
                $created[] = UserModuleRole::updateOrCreate(
                    [
                        'user_id' => $request->user_id,
                        'module_id' => $assignment['module_id'],
                        'role_id' => $assignment['role_id'],
                        'unit_kerja_id' => $assignment['unit_kerja_id'] ?? null,
                    ],
                    [
                        'granted_at' => now(),
                        'granted_by' => $request->user()->id,
                    ]
                );
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Role berhasil diberikan',
                'data' => $created,
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to bulk assign roles', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal memberikan role',
            ], 500);
        }
    }
}
