<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MsIndexKuesioner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MsIndexKuesionerController extends Controller
{
    public function index(Request $request)
    {
        $query = MsIndexKuesioner::query();

        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('kodeindex', 'ilike', '%' . $request->search . '%')
                    ->orWhere('keteranganindex', 'ilike', '%' . $request->search . '%');
            });
        }

        $perPage = $request->get('per_page', 10);
        $data = $query->orderBy('kodeindex')->paginate($perPage);

        return response()->json($data);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kodeindex' => 'required|string|max:20|unique:simmutu.mutu.ms_indexkuesioner,kodeindex',
            'keteranganindex' => 'required|string|max:255',
            'minnilai' => 'required|numeric|min:0',
            'maknilai' => 'required|numeric|min:0|gte:minnilai',
        ], [
            'maknilai.gte' => 'Nilai maksimal harus lebih besar atau sama dengan nilai minimal',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $data = MsIndexKuesioner::create([
                'kodeindex' => $request->kodeindex,
                'keteranganindex' => $request->keteranganindex,
                'minnilai' => $request->minnilai,
                'maknilai' => $request->maknilai,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Index kuesioner berhasil ditambahkan',
                'data' => $data,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan index kuesioner',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        $data = MsIndexKuesioner::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Index kuesioner tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function update(Request $request, $id)
    {
        $data = MsIndexKuesioner::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Index kuesioner tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'keteranganindex' => 'required|string|max:255',
            'minnilai' => 'required|numeric|min:0',
            'maknilai' => 'required|numeric|min:0|gte:minnilai',
        ], [
            'maknilai.gte' => 'Nilai maksimal harus lebih besar atau sama dengan nilai minimal',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $data->update([
                'keteranganindex' => $request->keteranganindex,
                'minnilai' => $request->minnilai,
                'maknilai' => $request->maknilai,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Index kuesioner berhasil diupdate',
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate index kuesioner',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        $data = MsIndexKuesioner::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Index kuesioner tidak ditemukan',
            ], 404);
        }

        try {
            $data->delete();

            return response()->json([
                'success' => true,
                'message' => 'Index kuesioner berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus index kuesioner',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function all()
    {
        $data = MsIndexKuesioner::orderBy('minnilai')->get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}

