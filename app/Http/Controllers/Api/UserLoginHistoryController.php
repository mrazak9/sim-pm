<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserLoginHistoryController extends Controller
{
    /**
     * Get user login history with filtering and pagination
     */
    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 15);
            $page = $request->get('page', 1);
            $roleFilter = $request->get('role');
            $sortBy = $request->get('sort_by', 't_logintime');
            $sortOrder = $request->get('sort_order', 'desc');

            // Simplified query - langsung ambil dari sc_usersession
            $query = DB::connection('simmutu')
                ->table('gate.sc_usersession')
                ->select([
                    'sessionid',
                    't_userid',
                    't_username',
                    't_logintime',
                    't_logouttime',
                    't_ipaddress',
                    't_osname'
                ]);

            // Filter by role jika ada - menggunakan subquery
            if ($roleFilter) {
                $query->whereExists(function ($subquery) use ($roleFilter) {
                    $subquery->select(DB::raw(1))
                        ->from('sc_user as u')
                        ->join('sc_userrole as ur', 'u.userid', '=', 'ur.userid')
                        ->whereColumn('u.username', 'sc_usersession.t_userid')
                        ->where('ur.koderole', $roleFilter);
                });
            }

            // Get total count untuk pagination
            $total = $query->count();

            // Apply sorting
            $query->orderBy($sortBy, $sortOrder);

            // Apply pagination
            $offset = ($page - 1) * $perPage;
            $data = $query
                ->offset($offset)
                ->limit($perPage)
                ->get();

            // Format data
            $formattedData = $data->map(function ($item) {
                return [
                    'sessionid' => $item->sessionid,
                    'user_id' => $item->t_userid,
                    'username' => $item->t_username,
                    'login_time' => $item->t_logintime,
                    'logout_time' => $item->t_logouttime,
                    'ip_address' => $item->t_ipaddress,
                    'os_info' => $item->t_osname,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedData,
                'meta' => [
                    'current_page' => (int) $page,
                    'per_page' => (int) $perPage,
                    'total' => $total,
                    'last_page' => $total > 0 ? (int) ceil($total / $perPage) : 1,
                    'from' => $total > 0 ? $offset + 1 : 0,
                    'to' => min($offset + $perPage, $total),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch user login history', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data riwayat login',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get available roles for filter dropdown
     */
    public function getRoles()
    {
        try {
            $roles = DB::connection('simmutu')
                ->table('gate.sc_role')
                ->select('koderole', 'namarole')
                ->orderBy('namarole')
                ->get();

            $formattedRoles = $roles->map(function ($role) {
                return [
                    'value' => $role->koderole,
                    'label' => $role->namarole . ' (' . $role->koderole . ')',
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedRoles,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch roles', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data role',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get login statistics
     */
    public function statistics()
    {
        try {
            $stats = [
                'total_sessions' => DB::connection('gate')->table('sc_usersession')->count(),
                'active_sessions' => DB::connection('gate')
                    ->table('sc_usersession')
                    ->whereNull('t_logouttime')
                    ->count(),
                'today_logins' => DB::connection('gate')
                    ->table('sc_usersession')
                    ->whereRaw("CAST(t_logintime AS DATE) = CAST(GETDATE() AS DATE)")
                    ->count(),
                'unique_users_today' => DB::connection('gate')
                    ->table('sc_usersession')
                    ->whereRaw("CAST(t_logintime AS DATE) = CAST(GETDATE() AS DATE)")
                    ->distinct('t_userid')
                    ->count('t_userid'),
            ];

            return response()->json([
                'success' => true,
                'data' => $stats,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch login statistics', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil statistik login',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}

