<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ModuleController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Module::query();

            // Filter by active status
            if ($request->has('is_active')) {
                $query->where('is_active', $request->boolean('is_active'));
            }

            // Search
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'ILIKE', "%{$search}%")
                        ->orWhere('name', 'ILIKE', "%{$search}%");
                });
            }

            $modules = $query->ordered()->get();

            return response()->json([
                'success' => true,
                'data' => $modules,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch modules', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data modul',
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:20|unique:modules,code',
            'name' => 'required|string|max:100',
            'url' => 'required|string|max:255',
            'icon' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        try {
            $module = Module::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Modul berhasil ditambahkan',
                'data' => $module,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Failed to create module', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan modul',
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $module = Module::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $module,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Modul tidak ditemukan',
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|string|max:20|unique:modules,code,' . $id,
            'name' => 'required|string|max:100',
            'url' => 'required|string|max:255',
            'icon' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        try {
            $module = Module::findOrFail($id);
            $module->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Modul berhasil diperbarui',
                'data' => $module,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update module', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui modul',
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $module = Module::findOrFail($id);
            $module->delete();

            return response()->json([
                'success' => true,
                'message' => 'Modul berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to delete module', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus modul',
            ], 500);
        }
    }

    public function toggleActive($id)
    {
        try {
            $module = Module::findOrFail($id);
            $module->is_active = !$module->is_active;
            $module->save();

            return response()->json([
                'success' => true,
                'message' => 'Status modul berhasil diubah',
                'data' => $module,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to toggle module status', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status modul',
            ], 500);
        }
    }
}
