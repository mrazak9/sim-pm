<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RkIndikator;
use App\Models\RkProgram;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;

class RkIndikatorController extends Controller
{
    /**
     * Display a listing of indikator with pagination
     */
    public function index(Request $request): JsonResponse
    {
        $query = RkIndikator::query()
            ->leftJoin('mutu.rk_program', 'mutu.rk_indikator.kodeprogram', '=', 'mutu.rk_program.kodeprogram')
            ->select(
                'mutu.rk_indikator.*',
                'mutu.rk_program.namaprogram',
                'mutu.rk_program.kodesasaran',
                'mutu.rk_program.koderenstra'
            );

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('mutu.rk_indikator.noik', 'ilike', "%{$search}%")
                    ->orWhere('mutu.rk_indikator.namaik', 'ilike', "%{$search}%")
                    ->orWhere('mutu.rk_indikator.kategori', 'ilike', "%{$search}%");
            });
        }

        // Filter by renstra
        if ($request->filled('koderenstra')) {
            $query->where('mutu.rk_program.koderenstra', $request->koderenstra);
        }

        // Filter by sasaran
        if ($request->filled('kodesasaran')) {
            $query->where('mutu.rk_program.kodesasaran', $request->kodesasaran);
        }

        // Filter by program
        if ($request->filled('kodeprogram')) {
            $query->where('mutu.rk_indikator.kodeprogram', $request->kodeprogram);
        }

        // Sorting
        $sortBy = $request->input('sort_by', 'nourut');
        $sortDir = $request->input('sort_dir', 'asc');
        $allowedSorts = ['id', 'nourut', 'noik', 'namaik', 'kategori'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy('mutu.rk_indikator.' . $sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        }

        $perPage = $request->input('per_page', 10);
        $data = $query->paginate($perPage);

        return response()->json($data);
    }

    /**
     * Get all indikator for dropdown
     */
    public function all(): JsonResponse
    {
        $data = RkIndikator::orderBy('nourut')->get();
        return response()->json($data);
    }

    /**
     * Store a newly created indikator
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'nourut' => 'nullable|integer',
            'noik' => 'required|string|max:50',
            'namaik' => 'required|string|max:500',
            'kategori' => 'nullable|string|max:100',
            'ukuran' => 'nullable|string|max:100',
            'kodeprogram' => 'nullable|string|max:50',
            'univ' => 'nullable|boolean',
            'fakultas' => 'nullable|boolean',
            'prodi' => 'nullable|boolean',
            'btik' => 'nullable|boolean',
            'bap' => 'nullable|boolean',
            'sdm' => 'nullable|boolean',
        ]);

        try {
            $indikator = RkIndikator::create([
                'nourut' => $request->nourut,
                'noik' => $request->noik,
                'namaik' => $request->namaik,
                'kategori' => $request->kategori,
                'ukuran' => $request->ukuran,
                'kodeprogram' => $request->kodeprogram,
                'univ' => $request->univ ?? false,
                'fakultas' => $request->fakultas ?? false,
                'prodi' => $request->prodi ?? false,
                'btik' => $request->btik ?? false,
                'bap' => $request->bap ?? false,
                'sdm' => $request->sdm ?? false,
            ]);

            return response()->json([
                'message' => 'Indikator kinerja berhasil ditambahkan',
                'data' => $indikator
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menambahkan indikator: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified indikator
     */
    public function show($id): JsonResponse
    {
        $indikator = RkIndikator::with('program')->find($id);

        if (!$indikator) {
            return response()->json(['message' => 'Indikator tidak ditemukan'], 404);
        }

        return response()->json($indikator);
    }

    /**
     * Update the specified indikator (in-place editing)
     */
    public function update(Request $request, $id): JsonResponse
    {
        $indikator = RkIndikator::find($id);

        if (!$indikator) {
            return response()->json(['message' => 'Indikator tidak ditemukan'], 404);
        }

        $request->validate([
            'nourut' => 'nullable|integer',
            'noik' => 'required|string|max:50',
            'namaik' => 'required|string|max:500',
            'kategori' => 'nullable|string|max:100',
            'ukuran' => 'nullable|string|max:100',
            'kodeprogram' => 'nullable|string|max:50',
            'univ' => 'nullable|boolean',
            'fakultas' => 'nullable|boolean',
            'prodi' => 'nullable|boolean',
            'btik' => 'nullable|boolean',
            'bap' => 'nullable|boolean',
            'sdm' => 'nullable|boolean',
        ]);

        try {
            $indikator->update([
                'nourut' => $request->nourut,
                'noik' => $request->noik,
                'namaik' => $request->namaik,
                'kategori' => $request->kategori,
                'ukuran' => $request->ukuran,
                'kodeprogram' => $request->kodeprogram,
                'univ' => $request->univ ?? false,
                'fakultas' => $request->fakultas ?? false,
                'prodi' => $request->prodi ?? false,
                'btik' => $request->btik ?? false,
                'bap' => $request->bap ?? false,
                'sdm' => $request->sdm ?? false,
            ]);

            return response()->json([
                'message' => 'Indikator kinerja berhasil diperbarui',
                'data' => $indikator
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal memperbarui indikator: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified indikator
     */
    public function destroy($id): JsonResponse
    {
        $indikator = RkIndikator::find($id);

        if (!$indikator) {
            return response()->json(['message' => 'Indikator tidak ditemukan'], 404);
        }

        try {
            $indikator->delete();
            return response()->json(['message' => 'Indikator kinerja berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal menghapus indikator: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Download Excel template
     */
    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Indikator');

        // Headers
        $headers = ['No Urut', 'No IK', 'Nama IK', 'Kategori', 'Ukuran', 'Kode Program', 'Univ', 'Fakultas', 'Prodi', 'BTIK', 'BAP', 'SDM'];
        $sheet->fromArray($headers, null, 'A1');

        // Style header
        $sheet->getStyle('A1:L1')->getFont()->setBold(true);
        $sheet->getStyle('A1:L1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('4472C4');
        $sheet->getStyle('A1:L1')->getFont()->getColor()->setRGB('FFFFFF');

        // Auto width
        foreach (range('A', 'L') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Add program list sheet for reference
        $programSheet = $spreadsheet->createSheet();
        $programSheet->setTitle('Daftar Program');
        $programSheet->fromArray(['Kode Program', 'Nama Program', 'Kode Sasaran'], null, 'A1');
        $programSheet->getStyle('A1:C1')->getFont()->setBold(true);

        $programs = RkProgram::orderBy('kodeprogram')->get(['kodeprogram', 'namaprogram', 'kodesasaran']);
        $row = 2;
        foreach ($programs as $program) {
            $programSheet->setCellValue('A' . $row, $program->kodeprogram);
            $programSheet->setCellValue('B' . $row, $program->namaprogram);
            $programSheet->setCellValue('C' . $row, $program->kodesasaran);
            $row++;
        }

        foreach (range('A', 'C') as $col) {
            $programSheet->getColumnDimension($col)->setAutoSize(true);
        }

        $spreadsheet->setActiveSheetIndex(0);

        $filename = 'template_indikator_kinerja_' . date('Ymd_His') . '.xlsx';
        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    /**
     * Import data from Excel
     */
    public function import(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:5120',
        ]);

        try {
            $file = $request->file('file');
            $spreadsheet = IOFactory::load($file->getPathname());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray();

            // Skip header row
            array_shift($rows);

            $imported = 0;
            $errors = [];

            foreach ($rows as $index => $row) {
                $rowNum = $index + 2;

                // Skip empty rows
                if (empty($row[1]) && empty($row[2])) {
                    continue;
                }

                try {
                    RkIndikator::create([
                        'nourut' => !empty($row[0]) ? (int)$row[0] : null,
                        'noik' => $row[1] ?? '',
                        'namaik' => $row[2] ?? '',
                        'kategori' => $row[3] ?? null,
                        'ukuran' => $row[4] ?? null,
                        'kodeprogram' => $row[5] ?? null,
                        'univ' => $this->parseBoolean($row[6] ?? null),
                        'fakultas' => $this->parseBoolean($row[7] ?? null),
                        'prodi' => $this->parseBoolean($row[8] ?? null),
                        'btik' => $this->parseBoolean($row[9] ?? null),
                        'bap' => $this->parseBoolean($row[10] ?? null),
                        'sdm' => $this->parseBoolean($row[11] ?? null),
                    ]);
                    $imported++;
                } catch (\Exception $e) {
                    $errors[] = "Baris {$rowNum}: " . $e->getMessage();
                }
            }

            $message = "Berhasil mengimport {$imported} data.";
            if (count($errors) > 0) {
                $message .= " " . count($errors) . " baris gagal.";
            }

            return response()->json([
                'message' => $message,
                'imported' => $imported,
                'errors' => array_slice($errors, 0, 10),
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal mengimport data: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Parse boolean value from Excel
     */
    private function parseBoolean($value): bool
    {
        if (is_null($value) || $value === '') {
            return false;
        }
        $value = strtolower(trim($value));
        return in_array($value, ['1', 'true', 'yes', 'ya', 'y', 'v', '✓']);
    }
}
