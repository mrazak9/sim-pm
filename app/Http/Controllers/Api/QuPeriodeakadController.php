<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\QuPeriodeakad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class QuPeriodeakadController extends Controller
{
    public function index()
    {
        try {
            $data = QuPeriodeakad::getAllData();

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
                'idperiode' => 'required|string|max:10',
                'namaperiode' => 'required|string|max:100',
            ], [
                'idperiode.required' => 'ID Periode harus diisi',
                'namaperiode.required' => 'Nama periode harus diisi',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $exists = DB::connection('simmutu')
                ->table('mutu.qu_periodeakad')
                ->where('idperiode', $request->idperiode)
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID Periode sudah digunakan',
                ], 422);
            }

            DB::connection('simmutu')
                ->table('mutu.qu_periodeakad')
                ->insert([
                    'idperiode' => $request->idperiode,
                    'namaperiode' => $request->namaperiode,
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

    public function show($idperiode)
    {
        try {
            $data = DB::connection('simmutu')
                ->table('mutu.qu_periodeakad')
                ->where('idperiode', $idperiode)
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

    public function tarikData()
    {
        try {
            $result = QuPeriodeakad::tarikPeriodeKue();

            return response()->json([
                'success' => true,
                'message' => "Berhasil menarik data. {$result['inserted']} data baru ditambahkan, {$result['updated']} data diperbarui dari total {$result['total']} data.",
                'data' => $result,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menarik data: ' . $e->getMessage(),
            ], 500);
        }
    }
}

