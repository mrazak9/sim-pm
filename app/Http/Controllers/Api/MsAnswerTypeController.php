<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MsAnswerType;
use App\Models\MsAnswerItem;
use App\Models\LvAnsChoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MsAnswerTypeController extends Controller
{
    public function index(Request $request)
    {
        $query = MsAnswerType::with(['answerChoice', 'answerItems']);

        if ($request->has('search') && $request->search) {
            $query->where('answertype', 'ilike', '%' . $request->search . '%');
        }

        $perPage = $request->get('per_page', 10);
        $data = $query->orderBy('kodeat')->paginate($perPage);

        return response()->json($data);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'answertype' => 'required|string|max:100',
            'kodeac' => 'required|string|exists:simmutu.mutu.lv_anschoice,kodeac',
            'answer_items' => 'nullable|array',
            'answer_items.*.valstring' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            return DB::connection('simmutu')->transaction(function () use ($request) {
                $answerType = MsAnswerType::create([
                    'answertype' => $request->answertype,
                    'kodeac' => $request->kodeac,
                ]);

                // Create answer items if provided
                if ($request->has('answer_items') && is_array($request->answer_items)) {
                    foreach ($request->answer_items as $item) {
                        if (!empty($item['valstring'])) {
                            MsAnswerItem::create([
                                'kodeat' => $answerType->kodeat,
                                'valstring' => $item['valstring'],
                            ]);
                        }
                    }
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Tipe jawaban berhasil ditambahkan',
                    'data' => $answerType->load(['answerChoice', 'answerItems']),
                ], 201);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan tipe jawaban',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        $data = MsAnswerType::with(['answerChoice', 'answerItems'])->find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Tipe jawaban tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function update(Request $request, $id)
    {
        $data = MsAnswerType::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Tipe jawaban tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'answertype' => 'required|string|max:100',
            'kodeac' => 'required|string|exists:simmutu.mutu.lv_anschoice,kodeac',
            'answer_items' => 'nullable|array',
            'answer_items.*.valstring' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            return DB::connection('simmutu')->transaction(function () use ($request, $data) {
                $data->update([
                    'answertype' => $request->answertype,
                    'kodeac' => $request->kodeac,
                ]);

                // Sync answer items
                MsAnswerItem::where('kodeat', $data->kodeat)->delete();

                if ($request->has('answer_items') && is_array($request->answer_items)) {
                    foreach ($request->answer_items as $item) {
                        if (!empty($item['valstring'])) {
                            MsAnswerItem::create([
                                'kodeat' => $data->kodeat,
                                'valstring' => $item['valstring'],
                            ]);
                        }
                    }
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Tipe jawaban berhasil diupdate',
                    'data' => $data->load(['answerChoice', 'answerItems']),
                ]);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate tipe jawaban',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        $data = MsAnswerType::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Tipe jawaban tidak ditemukan',
            ], 404);
        }

        try {
            return DB::connection('simmutu')->transaction(function () use ($data) {
                // Delete related answer items first
                MsAnswerItem::where('kodeat', $data->kodeat)->delete();
                $data->delete();

                return response()->json([
                    'success' => true,
                    'message' => 'Tipe jawaban berhasil dihapus',
                ]);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus tipe jawaban',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function all()
    {
        $data = MsAnswerType::with(['answerChoice', 'answerItems'])
            ->orderBy('answertype')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    // Get answer choices (lookup)
    public function getAnswerChoices()
    {
        $data = LvAnsChoice::orderBy('kodeac')->get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }
}

