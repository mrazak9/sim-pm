<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LvUserGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LvUserGroupController extends Controller
{
    public function index(Request $request)
    {
        $query = LvUserGroup::query();

        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('kodegroup', 'ilike', '%' . $request->search . '%')
                    ->orWhere('namagroup', 'ilike', '%' . $request->search . '%');
            });
        }

        $perPage = $request->get('per_page', 10);
        $data = $query->orderBy('kodegroup')->paginate($perPage);

        return response()->json($data);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kodegroup' => 'required|string|max:20|unique:simmutu.mutu.lv_usergroup,kodegroup',
            'namagroup' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $data = LvUserGroup::create([
                'kodegroup' => $request->kodegroup,
                'namagroup' => $request->namagroup,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Responden berhasil ditambahkan',
                'data' => $data,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan responden',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        $data = LvUserGroup::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Responden tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function update(Request $request, $id)
    {
        $data = LvUserGroup::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Responden tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'namagroup' => 'required|string|max:100',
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
                'namagroup' => $request->namagroup,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Responden berhasil diupdate',
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate responden',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        $data = LvUserGroup::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Responden tidak ditemukan',
            ], 404);
        }

        try {
            $data->delete();

            return response()->json([
                'success' => true,
                'message' => 'Responden berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus responden',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function all()
    {
        $data = LvUserGroup::orderBy('namagroup')->get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}

