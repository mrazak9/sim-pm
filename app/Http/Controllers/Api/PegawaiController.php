<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Pegawai::query();

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('namapeg', 'ilike', "%{$search}%")
                        ->orWhere('nip', 'ilike', "%{$search}%")
                        ->orWhere('nidn', 'ilike', "%{$search}%");
                });
            }

            $pegawai = $query->orderBy('namapeg')->get();

            return response()->json([
                'success' => true,
                'data' => $pegawai
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data pegawai',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
