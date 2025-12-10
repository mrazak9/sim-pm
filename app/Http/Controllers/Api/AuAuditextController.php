<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuAuditext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AuAuditextController extends Controller
{
    /**
     * Get paginated list
     */
    public function index(Request $request)
    {
        try {
            $params = [
                'page' => $request->input('page', 1),
                'per_page' => $request->input('per_page', 10),
                'sort_by' => $request->input('sort_by', 'idauditext'),
                'sort_order' => $request->input('sort_order', 'desc'),
                'filters' => $request->input('filters', []),
            ];

            $result = AuAuditext::getPagerData($params);

            return response()->json([
                'success' => true,
                'data' => $result['data'],
                'pagination' => [
                    'total' => $result['total'],
                    'per_page' => $result['per_page'],
                    'current_page' => $result['current_page'],
                    'last_page' => $result['last_page'],
                    'from' => $result['from'],
                    'to' => $result['to'],
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('AuAuditext index error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get single record
     */
    public function show($id)
    {
        try {
            $data = AuAuditext::getById($id);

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
            Log::error('AuAuditext show error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create new record
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'lembaga' => 'required|string|max:255',
                'tglakhir' => 'required|date',
                'opini' => 'nullable|string|max:255',
                'keterangan' => 'nullable|string',
                'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240', // 10MB
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $data = [
                'lembaga' => $request->input('lembaga'),
                'tglakhir' => $request->input('tglakhir'),
                'opini' => $request->input('opini'),
                'keterangan' => $request->input('keterangan'),
            ];

            // Handle file upload
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('fileauditext', $filename, 'public');
                $data['fileauditext'] = $filename;
            }

            $id = AuAuditext::createRecord($data);

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil disimpan',
                'data' => ['idauditext' => $id],
            ], 201);
        } catch (\Exception $e) {
            Log::error('AuAuditext store error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update record
     */
    public function update(Request $request, $id)
    {
        try {
            $existing = AuAuditext::getById($id);
            if (!$existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'lembaga' => 'required|string|max:255',
                'tglakhir' => 'required|date',
                'opini' => 'nullable|string|max:255',
                'keterangan' => 'nullable|string',
                'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:10240',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $data = [
                'lembaga' => $request->input('lembaga'),
                'tglakhir' => $request->input('tglakhir'),
                'opini' => $request->input('opini'),
                'keterangan' => $request->input('keterangan'),
            ];

            // Handle file upload
            if ($request->hasFile('file')) {
                // Delete old file
                if (!empty($existing->fileauditext)) {
                    $oldFilePath = 'fileauditext/' . $existing->fileauditext;
                    if (Storage::disk('public')->exists($oldFilePath)) {
                        Storage::disk('public')->delete($oldFilePath);
                    }
                }

                // Upload new file
                $file = $request->file('file');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('fileauditext', $filename, 'public');
                $data['fileauditext'] = $filename;
            }

            AuAuditext::updateRecord($id, $data);

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diupdate',
            ]);
        } catch (\Exception $e) {
            Log::error('AuAuditext update error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete record
     */
    public function destroy($id)
    {
        try {
            $result = AuAuditext::deleteRecord($id);

            if (!$result) {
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
            Log::error('AuAuditext destroy error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Download file
     */
    public function download($id)
    {
        try {
            $data = AuAuditext::getById($id);

            if (!$data || empty($data->fileauditext)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File tidak ditemukan',
                ], 404);
            }

            $filePath = 'fileauditext/' . $data->fileauditext;

            if (!Storage::disk('public')->exists($filePath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File tidak ditemukan di storage',
                ], 404);
            }

            return Storage::disk('public')->download($filePath, $data->fileauditext);
        } catch (\Exception $e) {
            Log::error('AuAuditext download error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mendownload file: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get filter columns
     */
    public function getFilterColumns()
    {
        try {
            $columns = AuAuditext::getFilterColumns();

            return response()->json([
                'success' => true,
                'data' => $columns,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil kolom filter: ' . $e->getMessage(),
            ], 500);
        }
    }
}
