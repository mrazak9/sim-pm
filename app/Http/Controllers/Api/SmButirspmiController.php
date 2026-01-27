<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SmButirspmi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class SmButirspmiController extends Controller
{
    public function index(Request $request)
    {
        try {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 10);
            $search = $request->input('search', '');
            $kodespmi = $request->input('kodespmi', '');

            // If no kodespmi provided, get last active edisi
            if (empty($kodespmi)) {
                $lastEdisi = SmButirspmi::getLastEdisiPenilaian();
                $kodespmi = $lastEdisi ? $lastEdisi->kodespmi : '';
            }

            $result = SmButirspmi::getPagerData($page, $perPage, $search, $kodespmi);

            return response()->json([
                'success' => true,
                'data' => $result['data'],
                'pagination' => [
                    'total' => $result['total'],
                    'per_page' => $result['per_page'],
                    'current_page' => $result['current_page'],
                    'last_page' => $result['last_page'],
                ],
                'current_kodespmi' => $kodespmi,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nobutirspmi' => 'required|string|max:50',
                'kodespmi' => 'required|string',
                'level' => 'required|integer|in:1,2',
                'butirspmi' => 'required|string',
                'bobot' => 'nullable|numeric',
                'aspeknilai' => 'nullable|string',
                'sumberdata' => 'nullable|string',
                'rumus' => 'nullable|string',
                'islabel' => 'nullable|string|max:1',
                'keterangan' => 'nullable|string',
            ], [
                'nobutirspmi.required' => 'Nomor butir harus diisi',
                'kodespmi.required' => 'Kode SPMI harus diisi',
                'level.required' => 'Level harus diisi',
                'level.in' => 'Level harus 1 atau 2',
                'butirspmi.required' => 'Elemen penilaian harus diisi',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $exists = DB::connection('simmutu')
                ->table('mutu.sm_butirspmi')
                ->where('nobutirspmi', $request->nobutirspmi)
                ->where('kodespmi', $request->kodespmi)
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nomor butir sudah digunakan untuk edisi ini',
                ], 422);
            }

            DB::connection('simmutu')
                ->table('mutu.sm_butirspmi')
                ->insert([
                    'nobutirspmi' => $request->nobutirspmi,
                    'kodespmi' => $request->kodespmi,
                    'parentnobutirspmi' => $request->parentnobutirspmi,
                    'level' => $request->level,
                    'butirspmi' => $request->butirspmi,
                    'bobot' => $request->bobot,
                    'aspeknilai' => $request->aspeknilai,
                    'sumberdata' => $request->sumberdata,
                    'rumus' => $request->rumus,
                    'islabel' => $request->islabel ?? 'N',
                    'keterangan' => $request->keterangan,
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil ditambahkan',
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show($nobutirspmi, $kodespmi)
    {
        try {
            $data = DB::connection('simmutu')
                ->table('mutu.sm_butirspmi')
                ->where('nobutirspmi', $nobutirspmi)
                ->where('kodespmi', $kodespmi)
                ->first();

            if (!$data) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, $nobutirspmi, $kodespmi)
    {
        try {
            $validator = Validator::make($request->all(), [
                'butirspmi' => 'required|string',
                'bobot' => 'nullable|numeric',
                'aspeknilai' => 'nullable|string',
                'sumberdata' => 'nullable|string',
                'rumus' => 'nullable|string',
                'islabel' => 'nullable|string|max:1',
                'keterangan' => 'nullable|string',
            ], [
                'butirspmi.required' => 'Elemen penilaian harus diisi',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $updated = DB::connection('simmutu')
                ->table('mutu.sm_butirspmi')
                ->where('nobutirspmi', $nobutirspmi)
                ->where('kodespmi', $kodespmi)
                ->update([
                    'butirspmi' => $request->butirspmi,
                    'bobot' => $request->bobot,
                    'aspeknilai' => $request->aspeknilai,
                    'sumberdata' => $request->sumberdata,
                    'rumus' => $request->rumus,
                    'islabel' => $request->islabel ?? 'N',
                    'keterangan' => $request->keterangan,
                ]);

            if (!$updated) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diperbarui',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Request $request)
    {
        try {
            $nobutirspmi = $request->input('nobutirspmi');
            $kodespmi = $request->input('kodespmi');

            if (!$nobutirspmi || !$kodespmi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter tidak lengkap',
                ], 400);
            }

            // Check if has children
            $hasChildren = DB::connection('simmutu')
                ->table('mutu.sm_butirspmi')
                ->where('parentnobutirspmi', $nobutirspmi)
                ->where('kodespmi', $kodespmi)
                ->exists();

            if ($hasChildren) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat menghapus elemen yang memiliki sub-elemen',
                ], 422);
            }

            $deleted = DB::connection('simmutu')
                ->table('mutu.sm_butirspmi')
                ->where('nobutirspmi', $nobutirspmi)
                ->where('kodespmi', $kodespmi)
                ->delete();

            if (!$deleted) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getEdisiList()
    {
        try {
            $data = SmButirspmi::getEdisiList();

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getNextNoButir(Request $request)
    {
        try {
            $kodespmi = $request->input('kodespmi');
            $parentNoButir = $request->input('parent_no_butir');

            if (!$kodespmi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kode SPMI harus diisi',
                ], 400);
            }

            $nextNo = SmButirspmi::getNextNoButir($kodespmi, $parentNoButir);

            return response()->json([
                'success' => true,
                'next_no' => $nextNo,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil nomor butir: ' . $e->getMessage(),
            ], 500);
        }
    }
}

