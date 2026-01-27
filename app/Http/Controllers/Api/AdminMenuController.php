<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminMenuController extends Controller
{
    /**
     * Get menu tree by modul
     */
    public function index(Request $request)
    {
        try {
            $kodemodul = $request->get('kodemodul');

            if (!$kodemodul) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kode modul harus diisi',
                ], 422);
            }

            $menus = DB::connection('simmutu')
                ->table('gate.sc_menu')
                ->where('kodemodul', $kodemodul)
                ->orderBy('infoleft')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $menus,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch menu', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data menu',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get navigation menu for specific module (for top bar)
     */
    public function getNavigationMenu(Request $request)
    {
        try {
            $kodemodul = $request->get('kodemodul', 'ADMIN');

            $menus = DB::connection('simmutu')
                ->table('gate.sc_menu')
                ->select('idmenu', 'idmenuparent', 'namamenu', 'namafile', 'kodeurutan')
                ->where('kodemodul', $kodemodul)
                ->orderBy('infoleft')
                ->get();

            // Build tree structure
            $tree = $this->buildMenuTree($menus);

            return response()->json([
                'success' => true,
                'data' => $tree,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch navigation menu', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil menu navigasi',
            ], 500);
        }
    }

    /**
     * Build menu tree structure
     */
    private function buildMenuTree($flatList)
    {
        $tree = [];
        $map = [];

        // Create map
        foreach ($flatList as $item) {
            $map[$item->idmenu] = [
                'idmenu' => $item->idmenu,
                'idmenuparent' => $item->idmenuparent,
                'namamenu' => $item->namamenu,
                'namafile' => $item->namafile,
                'kodeurutan' => $item->kodeurutan,
                'children' => [],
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
     * Get modul list for filter
     */
    public function getModulList()
    {
        try {
            $moduls = DB::connection('simmutu')
                ->table('gate.sc_modul')
                ->select('kodemodul', 'namamodul')
                ->orderBy('kodemodul')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $moduls,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch modul list', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data modul',
            ], 500);
        }
    }

    /**
     * Get single menu with files and access
     */
    public function show($idmenu)
    {
        try {
            $menu = DB::connection('simmutu')
                ->table('gate.sc_menu')
                ->where('idmenu', $idmenu)
                ->first();

            if (!$menu) {
                return response()->json([
                    'success' => false,
                    'message' => 'Menu tidak ditemukan',
                ], 404);
            }

            // Get files
            $files = DB::connection('simmutu')
                ->table('gate.sc_menufile')
                ->where('idmenu', $idmenu)
                ->get();

            // Get access
            $access = DB::connection('simmutu')
                ->table('gate.sc_menuakses')
                ->where('idmenu', $idmenu)
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'menu' => $menu,
                    'files' => $files,
                    'access' => $access,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch menu detail', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail menu',
            ], 500);
        }
    }

    /**
     * Create new menu
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'kodemodul' => 'required|string',
                'namamenu' => 'required|string|max:100',
                'namafile' => 'nullable|string|max:255',
                'idmenuparent' => 'nullable|integer',
            ]);

            DB::connection('simmutu')->beginTransaction();

            // Get parent info or set as root
            if ($request->idmenuparent) {
                $parent = DB::connection('simmutu')
                    ->table('gate.sc_menu')
                    ->where('idmenu', $request->idmenuparent)
                    ->first();

                $newLeft = $parent->inforight;
                $newLevel = $parent->levelmenu + 1;

                // Update existing nodes
                DB::connection('simmutu')
                    ->table('gate.sc_menu')
                    ->where('inforight', '>=', $newLeft)
                    ->increment('inforight', 2);

                DB::connection('simmutu')
                    ->table('gate.sc_menu')
                    ->where('infoleft', '>', $newLeft)
                    ->increment('infoleft', 2);
            } else {
                // Root menu
                $maxRight = DB::connection('simmutu')
                    ->table('gate.sc_menu')
                    ->where('kodemodul', $request->kodemodul)
                    ->max('inforight') ?? 0;

                $newLeft = $maxRight + 1;
                $newLevel = 0;
            }

            // Generate kodeurutan
            $kodeurutan = $this->generateKodeUrutan($request->kodemodul, $request->idmenuparent);

            // Insert menu
            DB::connection('simmutu')
                ->table('gate.sc_menu')
                ->insert([
                    'kodemodul' => $request->kodemodul,
                    'idmenuparent' => $request->idmenuparent,
                    'namamenu' => $request->namamenu,
                    'namafile' => $request->namafile,
                    'levelmenu' => $newLevel,
                    'infoleft' => $newLeft,
                    'inforight' => $newLeft + 1,
                    'kodeurutan' => $kodeurutan,
                ]);

            // Get the inserted ID
            $idmenu = DB::connection('simmutu')
                ->table('gate.sc_menu')
                ->where('kodemodul', $request->kodemodul)
                ->where('namamenu', $request->namamenu)
                ->where('infoleft', $newLeft)
                ->value('idmenu');

            DB::connection('simmutu')->commit();

            return response()->json([
                'success' => true,
                'message' => 'Menu berhasil ditambahkan',
                'data' => ['idmenu' => $idmenu],
            ], 201);
        } catch (\Exception $e) {
            DB::connection('simmutu')->rollBack();
            Log::error('Failed to create menu', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan menu',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Update menu
     */
    public function update(Request $request, $idmenu)
    {
        try {
            $request->validate([
                'namamenu' => 'required|string|max:100',
                'namafile' => 'nullable|string|max:255',
            ]);

            DB::connection('simmutu')
                ->table('gate.sc_menu')
                ->where('idmenu', $idmenu)
                ->update([
                    'namamenu' => $request->namamenu,
                    'namafile' => $request->namafile,
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Menu berhasil diupdate',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update menu', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate menu',
            ], 500);
        }
    }

    /**
     * Delete menu (cascade)
     */
    public function destroy($idmenu)
    {
        try {
            DB::connection('simmutu')->beginTransaction();

            $menu = DB::connection('simmutu')
                ->table('gate.sc_menu')
                ->where('idmenu', $idmenu)
                ->first();

            if (!$menu) {
                return response()->json([
                    'success' => false,
                    'message' => 'Menu tidak ditemukan',
                ], 404);
            }

            // Check if has children
            $hasChildren = DB::connection('simmutu')
                ->table('gate.sc_menu')
                ->where('idmenuparent', $idmenu)
                ->exists();

            if ($hasChildren) {
                return response()->json([
                    'success' => false,
                    'message' => 'Menu memiliki sub-menu, tidak dapat dihapus',
                ], 422);
            }

            $width = $menu->inforight - $menu->infoleft + 1;

            // Delete related data
            DB::connection('simmutu')->table('gate.sc_menufile')->where('idmenu', $idmenu)->delete();
            DB::connection('simmutu')->table('gate.sc_menuakses')->where('idmenu', $idmenu)->delete();
            DB::connection('simmutu')->table('gate.sc_menurole')->where('idmenu', $idmenu)->delete();

            // Delete menu
            DB::connection('simmutu')->table('gate.sc_menu')->where('idmenu', $idmenu)->delete();

            // Update left/right values
            DB::connection('simmutu')
                ->table('gate.sc_menu')
                ->where('inforight', '>', $menu->inforight)
                ->decrement('inforight', $width);

            DB::connection('simmutu')
                ->table('gate.sc_menu')
                ->where('infoleft', '>', $menu->inforight)
                ->decrement('infoleft', $width);

            DB::connection('simmutu')->commit();

            return response()->json([
                'success' => true,
                'message' => 'Menu berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            DB::connection('simmutu')->rollBack();
            Log::error('Failed to delete menu', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus menu',
            ], 500);
        }
    }

    /**
     * Add menu file
     */
    public function addFile(Request $request, $idmenu)
    {
        try {
            $request->validate([
                'namafile' => 'required|string|max:255',
            ]);

            DB::connection('simmutu')
                ->table('gate.sc_menufile')
                ->insert([
                    'idmenu' => $idmenu,
                    'namafile' => $request->namafile,
                ]);

            return response()->json([
                'success' => true,
                'message' => 'File berhasil ditambahkan',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to add menu file', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan file',
            ], 500);
        }
    }

    /**
     * Delete menu file
     */
    public function deleteFile($idmenufile)
    {
        try {
            DB::connection('simmutu')
                ->table('gate.sc_menufile')
                ->where('idmenufile', $idmenufile)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => 'File berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to delete menu file', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus file',
            ], 500);
        }
    }

    /**
     * Add menu access
     */
    public function addAccess(Request $request, $idmenu)
    {
        try {
            $request->validate([
                'kodeakses' => 'required|string|max:1',
                'namaakses' => 'required|string|max:50',
            ]);

            DB::connection('simmutu')
                ->table('gate.sc_menuakses')
                ->insert([
                    'idmenu' => $idmenu,
                    'kodeakses' => $request->kodeakses,
                    'namaakses' => $request->namaakses,
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Hak akses berhasil ditambahkan',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to add menu access', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan hak akses',
            ], 500);
        }
    }

    /**
     * Delete menu access
     */
    public function deleteAccess($idmenuakses)
    {
        try {
            DB::connection('simmutu')
                ->table('gate.sc_menuakses')
                ->where('idmenuakses', $idmenuakses)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => 'Hak akses berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to delete menu access', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus hak akses',
            ], 500);
        }
    }

    /**
     * Generate kodeurutan
     */
    private function generateKodeUrutan($kodemodul, $idmenuparent)
    {
        if (!$idmenuparent) {
            // Root level
            $maxUrutan = DB::connection('simmutu')
                ->table('gate.sc_menu')
                ->where('kodemodul', $kodemodul)
                ->whereNull('idmenuparent')
                ->max('kodeurutan');

            if (!$maxUrutan) {
                return '010000';
            }

            $nextNum = intval(substr($maxUrutan, 0, 2)) + 1;
            return str_pad($nextNum, 2, '0', STR_PAD_LEFT) . '0000';
        } else {
            // Child level
            $parent = DB::connection('simmutu')
                ->table('gate.sc_menu')
                ->where('idmenu', $idmenuparent)
                ->first();

            $maxUrutan = DB::connection('simmutu')
                ->table('gate.sc_menu')
                ->where('idmenuparent', $idmenuparent)
                ->max('kodeurutan');

            if (!$maxUrutan) {
                return $parent->kodeurutan + 100;
            }

            return $maxUrutan + 100;
        }
    }
}

