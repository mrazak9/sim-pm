<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminHakAksesController extends Controller
{
    /**
     * Get list of modules
     */
    public function getModulList()
    {
        try {
            $modules = DB::connection('simmutu')
                ->table('gate.sc_modul')
                ->select('kodemodul', 'namamodul')
                ->orderBy('kodemodul')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $modules
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading modul list: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat daftar modul'
            ], 500);
        }
    }

    /**
     * Get list of roles
     */
    public function getRoleList()
    {
        try {
            $roles = DB::connection('simmutu')
                ->table('gate.sc_role')
                ->select('koderole', 'namarole')
                ->orderBy('koderole')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $roles
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading role list: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat daftar role'
            ], 500);
        }
    }

    /**
     * Get menu tree with access rights for specific module and role
     */
    public function getMenuAccess(Request $request)
    {
        $request->validate([
            'kodemodul' => 'required|string',
            'koderole' => 'required|string'
        ]);

        try {
            $kodemodul = $request->kodemodul;
            $koderole = $request->koderole;

            // Get menu tree
            $menus = DB::connection('simmutu')
                ->table('gate.sc_menu')
                ->select('idmenu', 'idmenuparent', 'namamenu', 'namafile', 'kodeurutan')
                ->where('kodemodul', $kodemodul)
                ->orderBy('infoleft')
                ->get();

            // Get existing role access
            $roleAccess = DB::connection('simmutu')
                ->table('gate.sc_menurole')
                ->where('koderole', $koderole)
                ->get()
                ->keyBy('idmenu');

            // Get custom access definitions for each menu
            $customAccess = DB::connection('simmutu')
                ->table('gate.sc_menuakses')
                ->select('idmenu', 'kodeakses', 'namaakses')
                ->whereIn('idmenu', $menus->pluck('idmenu'))
                ->get()
                ->groupBy('idmenu');

            // Build tree with access info
            $menuTree = $this->buildAccessTree($menus, $roleAccess, $customAccess);

            return response()->json([
                'success' => true,
                'data' => [
                    'menus' => $menuTree,
                    'roleAccess' => $roleAccess,
                    'customAccess' => $customAccess
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading menu access: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat hak akses menu'
            ], 500);
        }
    }

    /**
     * Build tree structure with access information
     */
    private function buildAccessTree($flatList, $roleAccess, $customAccess)
    {
        $tree = [];
        $map = [];

        // Create map with access info
        foreach ($flatList as $item) {
            $access = $roleAccess->get($item->idmenu);
            $custom = $customAccess->get($item->idmenu, collect());

            $map[$item->idmenu] = [
                'idmenu' => $item->idmenu,
                'idmenuparent' => $item->idmenuparent,
                'namamenu' => $item->namamenu,
                'namafile' => $item->namafile,
                'kodeurutan' => $item->kodeurutan,
                'children' => [],
                'access' => [
                    'read' => $access ? true : false, // Always true if record exists
                    'insert' => $access ? (bool)$access->caninsert : false,
                    'update' => $access ? (bool)$access->canupdate : false,
                    'delete' => $access ? (bool)$access->candelete : false,
                    'custom' => $access ? $access->aksesmenu : ''
                ],
                'customAccessList' => $custom->map(function ($ca) {
                    return [
                        'kodeakses' => $ca->kodeakses,
                        'namaakses' => $ca->namaakses
                    ];
                })->values()->toArray()
            ];
        }

        // Build tree
        foreach ($flatList as $item) {
            if ($item->idmenuparent && isset($map[$item->idmenuparent])) {
                $map[$item->idmenuparent]['children'][] = &$map[$item->idmenu];
            } elseif (!$item->idmenuparent) {
                $tree[] = &$map[$item->idmenu];
            }
        }

        return $tree;
    }

    /**
     * Save access rights for role
     */
    public function saveAccess(Request $request)
    {
        $request->validate([
            'koderole' => 'required|string',
            'changes' => 'required|string' // Format: idmenu_kodeakses_value|idmenu_kodeakses_value
        ]);

        try {
            $koderole = $request->koderole;
            $changes = $request->changes;

            // Parse changes
            $changeArray = explode('|', $changes);
            $menuChanges = [];

            foreach ($changeArray as $change) {
                if (empty($change)) continue;

                $parts = explode('_', $change);
                if (count($parts) !== 3) continue;

                [$idmenu, $kodeakses, $value] = $parts;

                if (!isset($menuChanges[$idmenu])) {
                    $menuChanges[$idmenu] = [];
                }

                $menuChanges[$idmenu][$kodeakses] = (int)$value;
            }

            DB::connection('simmutu')->beginTransaction();

            foreach ($menuChanges as $idmenu => $accessChanges) {
                // Get current record
                $existing = DB::connection('simmutu')
                    ->table('gate.sc_menurole')
                    ->where('koderole', $koderole)
                    ->where('idmenu', $idmenu)
                    ->first();

                // Prepare data
                $data = [
                    'caninsert' => $existing ? $existing->caninsert : 0,
                    'canupdate' => $existing ? $existing->canupdate : 0,
                    'candelete' => $existing ? $existing->candelete : 0,
                    'aksesmenu' => $existing ? $existing->aksesmenu : ''
                ];

                // Apply changes
                foreach ($accessChanges as $kodeakses => $value) {
                    if ($kodeakses === 'read') {
                        // Read access is implicit - if record exists, read is granted
                        continue;
                    } elseif ($kodeakses === 'insert') {
                        $data['caninsert'] = $value;
                    } elseif ($kodeakses === 'update') {
                        $data['canupdate'] = $value;
                    } elseif ($kodeakses === 'delete') {
                        $data['candelete'] = $value;
                    } else {
                        // Custom access - single character code
                        $customCodes = str_split($data['aksesmenu']);

                        if ($value === 1) {
                            // Add code if not exists
                            if (!in_array($kodeakses, $customCodes)) {
                                $customCodes[] = $kodeakses;
                            }
                        } else {
                            // Remove code
                            $customCodes = array_filter($customCodes, function ($code) use ($kodeakses) {
                                return $code !== $kodeakses;
                            });
                        }

                        $data['aksesmenu'] = implode('', $customCodes);
                    }
                }

                // Check if any access is granted
                $hasAccess = $data['caninsert'] || $data['canupdate'] || $data['candelete'] || !empty($data['aksesmenu']);

                if ($existing) {
                    if ($hasAccess) {
                        // Update existing record
                        DB::connection('simmutu')
                            ->table('gate.sc_menurole')
                            ->where('koderole', $koderole)
                            ->where('idmenu', $idmenu)
                            ->update($data);
                    } else {
                        // Delete record if no access
                        DB::connection('simmutu')
                            ->table('gate.sc_menurole')
                            ->where('koderole', $koderole)
                            ->where('idmenu', $idmenu)
                            ->delete();
                    }
                } else {
                    if ($hasAccess) {
                        // Insert new record
                        DB::connection('simmutu')
                            ->table('gate.sc_menurole')
                            ->insert([
                                'koderole' => $koderole,
                                'idmenu' => $idmenu,
                                'caninsert' => $data['caninsert'],
                                'canupdate' => $data['canupdate'],
                                'candelete' => $data['candelete'],
                                'aksesmenu' => $data['aksesmenu']
                            ]);
                    }
                }
            }

            DB::connection('simmutu')->commit();

            return response()->json([
                'success' => true,
                'message' => 'Hak akses berhasil disimpan'
            ]);
        } catch (\Exception $e) {
            DB::connection('simmutu')->rollBack();
            Log::error('Error saving access: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan hak akses: ' . $e->getMessage()
            ], 500);
        }
    }
}

