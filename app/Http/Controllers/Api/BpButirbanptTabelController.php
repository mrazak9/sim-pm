<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BpButirbanptTabelController extends Controller
{
    // Kolom Utama
    public function index($nobutir, $kodebanpt)
    {
        try {
            $data = DB::connection('simmutu')
                ->table('mutu.bp_butirbanpttbl as t')
                ->where('t.nobutir', $nobutir)
                ->where('t.kodebanpt', $kodebanpt)
                ->orderBy('t.kodeurutan')
                ->get();

            // Load details untuk setiap kolom
            foreach ($data as $item) {
                $item->details = DB::connection('simmutu')
                    ->table('mutu.bp_butirbanpttbldet')
                    ->where('nobutirtbl', $item->nobutirtbl)
                    ->orderBy('kodeurutan')
                    ->get();
            }

            return response()->json(['success' => true, 'data' => $data]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nobutir' => 'required',
                'kodebanpt' => 'required',
                'kodeurutan' => 'required|integer',
                'namakolom' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }

            $id = DB::connection('simmutu')->table('mutu.bp_butirbanpttbl')->insertGetId([
                'nobutir' => $request->nobutir,
                'kodebanpt' => $request->kodebanpt,
                'kodeurutan' => $request->kodeurutan,
                'namakolom' => $request->namakolom,
                'nobutirdet' => $request->nobutirdet,
            ], 'nobutirtbl');

            return response()->json(['success' => true, 'message' => 'Kolom berhasil ditambahkan', 'id' => $id], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            DB::connection('simmutu')->table('mutu.bp_butirbanpttbl')
                ->where('nobutirtbl', $id)
                ->update([
                    'kodeurutan' => $request->kodeurutan,
                    'namakolom' => $request->namakolom,
                ]);

            return response()->json(['success' => true, 'message' => 'Kolom berhasil diperbarui']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            // Delete details first
            DB::connection('simmutu')->table('mutu.bp_butirbanpttbldet')->where('nobutirtbl', $id)->delete();
            // Delete main
            DB::connection('simmutu')->table('mutu.bp_butirbanpttbl')->where('nobutirtbl', $id)->delete();

            return response()->json(['success' => true, 'message' => 'Kolom berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // Sub-Kolom Detail
    public function storeDetail(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nobutirtbl' => 'required',
                'kodeurutan' => 'required|integer',
                'namakolomdet' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }

            $id = DB::connection('simmutu')->table('mutu.bp_butirbanpttbldet')->insertGetId([
                'nobutirtbl' => $request->nobutirtbl,
                'kodeurutan' => $request->kodeurutan,
                'namakolomdet' => $request->namakolomdet,
            ], 'nobutirtbldet');

            return response()->json(['success' => true, 'message' => 'Sub-kolom berhasil ditambahkan', 'id' => $id], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function updateDetail(Request $request, $id)
    {
        try {
            DB::connection('simmutu')->table('mutu.bp_butirbanpttbldet')
                ->where('nobutirtbldet', $id)
                ->update([
                    'kodeurutan' => $request->kodeurutan,
                    'namakolomdet' => $request->namakolomdet,
                ]);

            return response()->json(['success' => true, 'message' => 'Sub-kolom berhasil diperbarui']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function destroyDetail($id)
    {
        try {
            DB::connection('simmutu')->table('mutu.bp_butirbanpttbldet')->where('nobutirtbldet', $id)->delete();
            return response()->json(['success' => true, 'message' => 'Sub-kolom berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}

