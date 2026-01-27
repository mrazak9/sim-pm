<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AdminDashboardController extends Controller
{
    /**
     * Debug endpoint to check raw query results
     */
    public function debugLoginStatistics(Request $request)
    {
        try {
            $rawData = DB::connection('gate')
                ->select("
                    SELECT t_logintime::date as date, COUNT(*) as count
                    FROM sc_usersession
                    WHERE t_logintime::date >= current_date - 13
                    GROUP BY t_logintime::date
                    ORDER BY t_logintime::date ASC
                ");

            $totalCount = DB::connection('gate')
                ->table('sc_usersession')
                ->whereRaw("t_logintime::date >= current_date - 13")
                ->count();

            return response()->json([
                'success' => true,
                'raw_data' => $rawData,
                'total_count' => $totalCount,
                'row_count' => count($rawData)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch debug data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user login statistics for the last 14 days
     */
    public function loginStatistics(Request $request)
    {
        try {
            // Use raw query to ensure proper grouping in PostgreSQL
            $query = "
                SELECT t_logintime::date as date, COUNT(*) as count
                FROM gate.sc_usersession
                WHERE t_logintime::date >= current_date - 13
                GROUP BY t_logintime::date
                ORDER BY t_logintime::date ASC
            ";

            $data = DB::connection('simmutu')->select($query);

            // Log raw data for debugging
            Log::info('Login Statistics Raw Data:', [
                'query' => $query,
                'raw_data' => $data,
                'count' => count($data)
            ]);

            // Convert to collection for easier manipulation
            $dataCollection = collect($data);

            // Fill missing dates with 0
            $result = [];
            for ($i = 13; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i)->format('Y-m-d');
                $found = $dataCollection->firstWhere('date', $date);
                $count = $found ? (int)$found->count : 0;

                $result[] = [
                    'date' => $date,
                    'count' => $count
                ];

                // Log each date processing
                Log::debug("Processing date: $date, found: " . ($found ? 'yes' : 'no') . ", count: $count");
            }

            return response()->json([
                'success' => true,
                'data' => $result,
                'debug_raw_count' => count($data) // Temporary debug info
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch login statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get login time distribution (WIB)
     */
    public function loginTimeDistribution(Request $request)
    {
        try {
            $data = DB::connection('simmutu')
                ->table('gate.sc_usersession')
                ->selectRaw("EXTRACT(HOUR FROM t_logintime::timestamp) as hour")
                ->whereRaw("t_logintime::date >= current_date - 13")
                ->get();

            // Definisi range waktu
            $timeRanges = [
                '06-10' => ['start' => 6, 'end' => 10],
                '10-14' => ['start' => 10, 'end' => 14],
                '14-18' => ['start' => 14, 'end' => 18],
                '18-22' => ['start' => 18, 'end' => 22],
            ];

            // Inisialisasi counter
            $distribution = [
                '06-10' => 0,
                '10-14' => 0,
                '14-18' => 0,
                '18-22' => 0,
                'Lainnya' => 0
            ];

            // Hitung jumlah login per jam yang masuk dalam range
            foreach ($data as $row) {
                $hour = (int) $row->hour;
                $found = false;

                foreach ($timeRanges as $key => $range) {
                    if ($hour >= $range['start'] && $hour < $range['end']) {
                        $distribution[$key]++;
                        $found = true;
                        break;
                    }
                }

                if (!$found) {
                    $distribution['Lainnya']++;
                }
            }

            $total = array_sum($distribution);
            $result = [];

            // Format output dengan label yang sesuai
            $labelMap = [
                '06-10' => '06:00 - 10:00',
                '10-14' => '10:00 - 14:00',
                '14-18' => '14:00 - 18:00',
                '18-22' => '18:00 - 22:00',
                'Lainnya' => 'Lainnya'
            ];

            foreach ($distribution as $key => $count) {
                $result[] = [
                    'label' => $labelMap[$key],
                    'count' => $count,
                    'percentage' => $total > 0 ? round(($count / $total) * 100, 2) : 0
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch login time distribution',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get browser usage statistics
     */
    public function browserStatistics(Request $request)
    {
        try {
            $data = DB::connection('simmutu')
                ->table('gate.sc_usersession')
                ->select('t_osname')
                ->whereRaw("t_logintime::date >= current_date - 13")
                ->get();

            $browsers = [];
            $totalLogins = count($data);

            foreach ($data as $row) {
                $userAgent = $row->t_osname;
                $browser = $this->detectBrowser($userAgent);

                if (!isset($browsers[$browser['name']])) {
                    $browsers[$browser['name']] = [
                        'name' => $browser['name'],
                        'count' => 0,
                        'versions' => []
                    ];
                }

                $browsers[$browser['name']]['count']++;

                // Simpan versi dengan format yang lebih bersih (hanya major version)
                $majorVersion = $this->getMajorVersion($browser['version']);
                if (!isset($browsers[$browser['name']]['versions'][$majorVersion])) {
                    $browsers[$browser['name']]['versions'][$majorVersion] = 0;
                }
                $browsers[$browser['name']]['versions'][$majorVersion]++;
            }

            $result = [];

            foreach ($browsers as $browserName => $browserData) {
                $versions = [];

                // Sort versions descending
                arsort($browserData['versions']);

                foreach ($browserData['versions'] as $version => $count) {
                    $versions[] = [
                        'version' => $version,
                        'count' => $count,
                        'percentage' => $totalLogins > 0 ? round(($count / $totalLogins) * 100, 2) : 0
                    ];
                }

                $result[] = [
                    'name' => $browserName,
                    'count' => $browserData['count'],
                    'percentage' => $totalLogins > 0 ? round(($browserData['count'] / $totalLogins) * 100, 2) : 0,
                    'versions' => $versions
                ];
            }

            // Sort by count descending
            usort($result, function ($a, $b) {
                return $b['count'] - $a['count'];
            });

            return response()->json([
                'success' => true,
                'data' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch browser statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Detect browser from user agent string
     */
    private function detectBrowser($userAgent)
    {
        $browser = 'Lainnya';
        $version = '';

        // Chrome (check before Safari as Chrome includes Safari in UA)
        if (preg_match('/Chrome\/([0-9.]+)/', $userAgent, $matches) && !preg_match('/Edg/', $userAgent)) {
            $browser = 'Chrome';
            $version = $matches[1];
        }
        // Firefox
        elseif (preg_match('/Firefox\/([0-9.]+)/', $userAgent, $matches)) {
            $browser = 'Firefox';
            $version = $matches[1];
        }
        // MSIE or Edge
        elseif (preg_match('/MSIE ([0-9.]+)/', $userAgent, $matches) || preg_match('/Trident.*rv:([0-9.]+)/', $userAgent, $matches)) {
            $browser = 'MSIE';
            $version = $matches[1];
        } elseif (preg_match('/Edge\/([0-9.]+)/', $userAgent, $matches) || preg_match('/Edg\/([0-9.]+)/', $userAgent, $matches)) {
            $browser = 'Edge';
            $version = $matches[1];
        }
        // Opera
        elseif (preg_match('/Opera\/([0-9.]+)/', $userAgent, $matches) || preg_match('/OPR\/([0-9.]+)/', $userAgent, $matches)) {
            $browser = 'Opera';
            $version = $matches[1];
        }
        // Safari (must be checked after Chrome)
        elseif (preg_match('/Safari\/([0-9.]+)/', $userAgent, $matches) && !preg_match('/Chrome/', $userAgent)) {
            $browser = 'Safari';
            if (preg_match('/Version\/([0-9.]+)/', $userAgent, $versionMatches)) {
                $version = $versionMatches[1];
            }
        }

        return [
            'name' => $browser,
            'version' => $version
        ];
    }

    /**
     * Get major version from version string
     */
    private function getMajorVersion($version)
    {
        if (empty($version)) {
            return '';
        }

        // Extract major version (before first dot)
        $parts = explode('.', $version);
        return $parts[0];
    }

    /**
     * Get user roles for role switching
     */
    public function getUserRoles(Request $request)
    {
        try {
            $user = $request->user();

            // Use Eloquent model for proper parameter binding
            $roles = \App\Models\LegacyUserRole::where('userid', $user->userid)
                ->with('role')
                ->get()
                ->map(function ($userRole) {
                    return [
                        'koderole' => $userRole->koderole,
                        'namarole' => $userRole->role ? $userRole->role->namarole : $userRole->koderole,
                    ];
                })
                ->unique('koderole')
                ->values();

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
     * Change user role
     */
    public function changeRole(Request $request)
    {
        $request->validate([
            'koderole' => 'required|string'
        ]);

        try {
            $user = $request->user();

            // Verify user has this role using Eloquent
            $hasRole = \App\Models\LegacyUserRole::where('userid', $user->userid)
                ->where('koderole', $request->koderole)
                ->exists();

            if (!$hasRole) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have access to this role'
                ], 403);
            }

            // Update session or store in user preferences
            session(['current_role' => $request->koderole]);

            return response()->json([
                'success' => true,
                'message' => 'Role changed successfully',
                'data' => [
                    'koderole' => $request->koderole
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to change role',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

