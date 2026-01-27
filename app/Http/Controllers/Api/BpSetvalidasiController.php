<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BpSetvalidasi;
use App\Models\BpSethakakses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class BpSetvalidasiController extends Controller
{
    public function index(Request $request)
    {
        try {
            $periodebanpt = $request->input('periodebanpt');
            $kodejenisbuku = $request->input('kodejenisbuku');
            $kodeakses = $request->input('kodeakses');

            if (!$periodebanpt || !$kodejenisbuku || !$kodeakses) {
                return response()->json([
                    'success' => false,
                    'message' => 'Filter periode, jenis buku, dan hak akses harus dipilih',
                ], 400);
            }

            $data = BpSetvalidasi::getListData($periodebanpt, $kodejenisbuku, $kodeakses);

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

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'periodebanpt' => 'required|string',
                'kodejenisbuku' => 'required|string',
                'kodeakses' => 'required|string|in:P,F,V',
                'koderole' => 'required|string',
                'kodevalidasi' => 'required|string',
                'urutan' => 'required|integer|min:1',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $exists = DB::connection('simmutu')
                ->table('mutu.bp_setvalidasi')
                ->where('periodebanpt', $request->periodebanpt)
                ->where('kodejenisbuku', $request->kodejenisbuku)
                ->where('kodeakses', $request->kodeakses)
                ->where('koderole', $request->koderole)
                ->where('kodevalidasi', $request->kodevalidasi)
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Setting validasi sudah ada',
                ], 422);
            }

            DB::connection('simmutu')
                ->table('mutu.bp_setvalidasi')
                ->insert([
                    'periodebanpt' => $request->periodebanpt,
                    'kodejenisbuku' => $request->kodejenisbuku,
                    'kodeakses' => $request->kodeakses,
                    'koderole' => $request->koderole,
                    'kodevalidasi' => $request->kodevalidasi,
                    'urutan' => $request->urutan,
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

    public function destroy(Request $request)
    {
        try {
            $periodebanpt = $request->input('periodebanpt');
            $kodejenisbuku = $request->input('kodejenisbuku');
            $kodeakses = $request->input('kodeakses');
            $koderole = $request->input('koderole');
            $kodevalidasi = $request->input('kodevalidasi');

            if (!$periodebanpt || !$kodejenisbuku || !$kodeakses || !$koderole || !$kodevalidasi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter tidak lengkap',
                ], 400);
            }

            $deleted = DB::connection('simmutu')
                ->table('mutu.bp_setvalidasi')
                ->where('periodebanpt', $periodebanpt)
                ->where('kodejenisbuku', $kodejenisbuku)
                ->where('kodeakses', $kodeakses)
                ->where('koderole', $koderole)
                ->where('kodevalidasi', $kodevalidasi)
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

    public function getPeriodeList()
    {
        try {
            $data = BpSethakakses::getPeriodeList();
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

    public function getJenisBukuList()
    {
        try {
            $data = BpSethakakses::getJenisBukuList();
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

    public function getRoleBorang(Request $request)
    {
        try {
            $periodebanpt = $request->input('periodebanpt');
            $kodejenisbuku = $request->input('kodejenisbuku');
            $kodeakses = $request->input('kodeakses');

            if (!$periodebanpt || !$kodejenisbuku || !$kodeakses) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter tidak lengkap',
                ], 400);
            }

            $data = BpSetvalidasi::getRoleBorang($periodebanpt, $kodejenisbuku, $kodeakses);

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

    public function getValidasiByAkses(Request $request)
    {
        try {
            $kodeakses = $request->input('kodeakses');

            if (!$kodeakses) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kode akses harus diisi',
                ], 400);
            }

            $data = BpSetvalidasi::getValidasiByAkses($kodeakses);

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

    public function getUrutanData(Request $request)
    {
        try {
            $periodebanpt = $request->input('periodebanpt');
            $kodejenisbuku = $request->input('kodejenisbuku');
            $kodeakses = $request->input('kodeakses');

            if (!$periodebanpt || !$kodejenisbuku || !$kodeakses) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter tidak lengkap',
                ], 400);
            }

            $data = BpSetvalidasi::getUrutanData($periodebanpt, $kodejenisbuku, $kodeakses);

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

    public function saveUrutan(Request $request)
    {
        try {
            $periodebanpt = $request->input('periodebanpt');
            $kodejenisbuku = $request->input('kodejenisbuku');
            $kodeakses = $request->input('kodeakses');
            $urutanData = $request->input('urutan_data', []);

            if (!$periodebanpt || !$kodejenisbuku || !$kodeakses) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter tidak lengkap',
                ], 400);
            }

            if (empty($urutanData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data urutan tidak boleh kosong',
                ], 400);
            }

            BpSetvalidasi::updateUrutan($periodebanpt, $kodejenisbuku, $kodeakses, $urutanData);

            return response()->json([
                'success' => true,
                'message' => 'Urutan berhasil disimpan',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan urutan: ' . $e->getMessage(),
            ], 500);
        }
    }
}

