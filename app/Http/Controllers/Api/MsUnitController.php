<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MsUnit;
use Illuminate\Http\Request;

class MsUnitController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = MsUnit::query();

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('kodeunit', 'ILIKE', "%{$search}%")
                        ->orWhere('namaunit', 'ILIKE', "%{$search}%");
                });
            }

            $units = $query->orderBy('kodeunit')->get();

            return response()->json([
                'data' => $units
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengambil data unit',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
