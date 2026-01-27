<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BpButirbanpt;
use App\Models\BpBanpt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class BpButirbanptController extends Controller
{
    public function index(Request $request)
    {
        try {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 10);
            $search = $request->input('search', '');
            $kodebanpt = $request->input('kodebanpt');

            // Jika tidak ada kodebanpt, ambil yang terakhir
            if (!$kodebanpt) {
                $kodebanpt = BpButirbanpt::getLatestKodebanpt();
            }

            $result = BpButirbanpt::getPagerData($page, $perPage, $search, $kodebanpt);

            return response()->json([
                'success' => true,
                'data' => $result['data'],
                'pagination' => [
                    'total' => $result['total'],
                    'per_page' => $result['per_page'],
                    'current_page' => $result['current_page'],
                    'last_page' => $result['last_page'],
                ],
                'current_kodebanpt' => $kodebanpt,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function show($nobutir, $kodebanpt)
    {
        try {
            $butir = DB::connection('simmutu')
                ->table('mutu.bp_butirbanpt')
                ->where('nobutir', $nobutir)
                ->where('kodebanpt', $kodebanpt)
                ->first();

            if (!$butir) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $butir,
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
                'nobutir' => 'required|string',
                'kodebanpt' => 'required|string',
                'butirbanpt' => 'required|string',
                'level' => 'required|integer',
            ], [
                'nobutir.required' => 'No. butir harus diisi',
                'kodebanpt.required' => 'Kode BANPT harus diisi',
                'butirbanpt.required' => 'Nama butir harus diisi',
                'level.required' => 'Level harus diisi',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            // Check if already exists
            $exists = DB::connection('simmutu')
                ->table('mutu.bp_butirbanpt')
                ->where('nobutir', $request->nobutir)
                ->where('kodebanpt', $request->kodebanpt)
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'No. butir sudah ada untuk edisi ini',
                ], 422);
            }

            DB::connection('simmutu')
                ->table('mutu.bp_butirbanpt')
                ->insert([
                    'nobutir' => $request->nobutir,
                    'kodebanpt' => $request->kodebanpt,
                    'parentnobutir' => $request->parentnobutir,
                    'level' => $request->level,
                    'butirbanpt' => $request->butirbanpt,
                    'uraian' => $request->uraian,
                    'sumberdata' => $request->sumberdata,
                    'tipejwbn' => $request->tipejwbn,
                    'ismenu' => $request->ismenu ?? 'N',
                    'islampiran' => $request->islampiran ?? 'N',
                    'keterangan' => $request->keterangan,
                    'satuan' => $request->satuan,
                    'nourut' => $request->nourut ?? 0,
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

    public function update(Request $request, $nobutir, $kodebanpt)
    {
        try {
            $validator = Validator::make($request->all(), [
                'butirbanpt' => 'required|string',
            ], [
                'butirbanpt.required' => 'Nama butir harus diisi',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $updated = DB::connection('simmutu')
                ->table('mutu.bp_butirbanpt')
                ->where('nobutir', $nobutir)
                ->where('kodebanpt', $kodebanpt)
                ->update([
                    'butirbanpt' => $request->butirbanpt,
                    'uraian' => $request->uraian,
                    'sumberdata' => $request->sumberdata,
                    'tipejwbn' => $request->tipejwbn,
                    'ismenu' => $request->ismenu ?? 'N',
                    'islampiran' => $request->islampiran ?? 'N',
                    'keterangan' => $request->keterangan,
                    'satuan' => $request->satuan,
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
            $nobutir = $request->input('nobutir');
            $kodebanpt = $request->input('kodebanpt');

            $deleted = DB::connection('simmutu')
                ->table('mutu.bp_butirbanpt')
                ->where('nobutir', $nobutir)
                ->where('kodebanpt', $kodebanpt)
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
            $data = BpBanpt::where('isaktif', 'Y')
                ->orderBy('edisi', 'desc')
                ->get(['kodebanpt', 'namabanpt', 'edisi']);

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
}

