<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MsRekanan;
use Illuminate\Http\Request;

class MsRekananController extends Controller
{
    public function index(Request $request)
    {
        $query = MsRekanan::query();

        // Filter by jenis rekanan (default: W = Wali Mahasiswa)
        $jenisrekanan = $request->get('jenisrekanan', 'W');
        if ($jenisrekanan) {
            $query->where('jenisrekanan', $jenisrekanan);
        }

        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('namarekanan', 'ilike', '%' . $request->search . '%')
                    ->orWhere('email', 'ilike', '%' . $request->search . '%')
                    ->orWhere('telepon', 'ilike', '%' . $request->search . '%')
                    ->orWhere('walimahasiswa', 'ilike', '%' . $request->search . '%');
            });
        }

        $perPage = $request->get('per_page', 10);
        $data = $query->orderBy('namarekanan')->paginate($perPage);

        // Add jenis label to each item
        $data->getCollection()->transform(function ($item) {
            $item->jenis_label = $item->jenis_label;
            return $item;
        });

        return response()->json($data);
    }

    public function show($id)
    {
        $data = MsRekanan::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Rekanan tidak ditemukan',
            ], 404);
        }

        $data->jenis_label = $data->jenis_label;

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function destroy($id)
    {
        $data = MsRekanan::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Rekanan tidak ditemukan',
            ], 404);
        }

        try {
            $data->delete();

            return response()->json([
                'success' => true,
                'message' => 'Rekanan berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus rekanan',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function getJenisOptions()
    {
        return response()->json([
            'success' => true,
            'data' => MsRekanan::getJenisOptions(),
        ]);
    }
}
