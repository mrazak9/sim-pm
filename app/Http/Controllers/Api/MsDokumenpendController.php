<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MsDokumenpend;
use App\Models\BpBanpt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class MsDokumenpendController extends Controller
{
    public function index(Request $request)
    {
        try {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 10);
            $search = $request->input('search', '');
            $kodebanpt = $request->input('kodebanpt');

            if (!$kodebanpt) {
                $kodebanpt = BpBanpt::where('isaktif', 'Y')
                    ->orderBy('edisi', 'desc')
                    ->value('kodebanpt');
            }

            $result = MsDokumenpend::getPagerData($page, $perPage, $search, $kodebanpt);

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

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'kodedokumenpend' => 'required|string',
                'kodebanpt' => 'required|string',
                'nobutir' => 'required|string',
                'keterangan' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            // Check duplicate
            $exists = DB::connection('simmutu')
                ->table('mutu.ms_dokumenpend')
                ->where('kodedokumenpend', $request->kodedokumenpend)
                ->where('kodebanpt', $request->kodebanpt)
                ->where('nobutir', $request->nobutir)
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dokumen pendukung sudah ada',
                ], 422);
            }

            DB::connection('simmutu')
                ->table('mutu.ms_dokumenpend')
                ->insert([
                    'kodedokumenpend' => $request->kodedokumenpend,
                    'kodebanpt' => $request->kodebanpt,
                    'nobutir' => $request->nobutir,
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

    public function update(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'keterangan' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $updated = DB::connection('simmutu')
                ->table('mutu.ms_dokumenpend')
                ->where('kodedokumenpend', $request->kodedokumenpend)
                ->where('kodebanpt', $request->kodebanpt)
                ->where('nobutir', $request->nobutir)
                ->update(['keterangan' => $request->keterangan]);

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
            $deleted = DB::connection('simmutu')
                ->table('mutu.ms_dokumenpend')
                ->where('kodedokumenpend', $request->kodedokumenpend)
                ->where('kodebanpt', $request->kodebanpt)
                ->where('nobutir', $request->nobutir)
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

    public function getButirList($kodebanpt)
    {
        try {
            $data = DB::connection('simmutu')
                ->table('mutu.bp_butirbanpt')
                ->where('kodebanpt', $kodebanpt)
                ->where('islampiran', 'Y')
                ->orderBy('nobutir')
                ->get(['nobutir', 'butirbanpt']);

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

