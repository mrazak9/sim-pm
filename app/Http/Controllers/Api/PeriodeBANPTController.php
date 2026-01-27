<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PeriodeBANPT;
use App\Models\SettingBorangUI;
use App\Models\Unit;
use App\Models\BorangMapping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeriodeBANPTController extends Controller
{
    /**
     * Get all periode BANPT
     */
    public function index()
    {
        try {
            // First, let's check if the table exists and what columns it has
            $columns = DB::connection('simmutu')
                ->select("SELECT column_name FROM information_schema.columns WHERE table_schema = 'mutu' AND table_name = 'bp_periodebanpt' ORDER BY ordinal_position");

            if (empty($columns)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Table bp_periodebanpt not found in mutu schema',
                    'debug' => 'Available columns: none (table may not exist)',
                ], 404);
            }

            // Get the actual column names
            $columnNames = array_map(fn($col) => $col->column_name, $columns);

            // Query without ordering first to see what we get
            $periodes = DB::connection('simmutu')
                ->table('mutu.bp_periodebanpt')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $periodes,
                'debug' => [
                    'columns' => $columnNames,
                    'count' => count($periodes),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching periode: ' . $e->getMessage(),
                'debug' => [
                    'connection' => 'simmutu',
                    'table' => 'mutu.bp_periodebanpt',
                ],
            ], 500);
        }
    }

    /**
     * Get single periode
     */
    public function show($periodebanpt)
    {
        try {
            $periode = PeriodeBANPT::getPeriodeById($periodebanpt);

            if (!$periode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Periode not found',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $periode,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching periode: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Create new periode
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'semester' => 'required|in:1,2',
                'tahun' => 'required|digits:4',
                'namaperiodebanpt' => 'required|string',
                'tglawal' => 'required|date',
                'tglakhir' => 'required|date|after:tglawal',
                'tglawalnilai' => 'required|date',
                'tglakhirnilai' => 'required|date|after:tglawalnilai',
                'isaktif' => 'boolean',
            ]);

            $periode = PeriodeBANPT::createPeriode($validated);

            return response()->json([
                'success' => true,
                'message' => 'Periode created successfully',
                'data' => $periode,
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating periode: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update periode
     */
    public function update(Request $request, $periodebanpt)
    {
        try {
            $validated = $request->validate([
                'semester' => 'sometimes|in:1,2',
                'tahun' => 'sometimes|digits:4',
                'namaperiodebanpt' => 'sometimes|string',
                'tglawal' => 'sometimes|date',
                'tglakhir' => 'sometimes|date',
                'tglawalnilai' => 'sometimes|date',
                'tglakhirnilai' => 'sometimes|date',
                'isaktif' => 'sometimes|boolean',
            ]);

            $periode = PeriodeBANPT::updatePeriode($periodebanpt, $validated);

            if (!$periode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Periode not found',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Periode updated successfully',
                'data' => $periode,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating periode: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete periode
     */
    public function destroy($periodebanpt)
    {
        try {
            // Delete settings first
            SettingBorangUI::deleteSettingsByPeriode($periodebanpt);

            // Delete periode
            $deleted = PeriodeBANPT::deletePeriode($periodebanpt);

            if (!$deleted) {
                return response()->json([
                    'success' => false,
                    'message' => 'Periode not found',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Periode deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting periode: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get units for periode
     */
    public function getUnits($periodebanpt)
    {
        try {
            $units = DB::connection('simmutu')
                ->table('mutu.ms_unit')
                ->select('kodeunit', 'namaunit')
                ->orderBy('namaunit')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $units,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching units: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get borang editions
     */
    public function getEditions()
    {
        try {
            $editions = DB::connection('simmutu')
                ->table('mutu.borang_mapping')
                ->select('kodebanpt')
                ->distinct()
                ->orderBy('kodebanpt')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $editions,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching editions: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get settings for unit
     */
    public function getUnitSettings($periodebanpt, $kodeunit)
    {
        try {
            $settings = SettingBorangUI::getSettingsByPeriodeAndUnit($periodebanpt, $kodeunit);

            return response()->json([
                'success' => true,
                'data' => $settings,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching settings: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Save unit settings
     */
    public function saveUnitSettings(Request $request, $periodebanpt, $kodeunit)
    {
        try {
            $validated = $request->validate([
                'kodebanpt' => 'required|array',
                'kodebanpt.*' => 'string',
            ]);

            SettingBorangUI::saveSetting($periodebanpt, $kodeunit, $validated['kodebanpt']);

            return response()->json([
                'success' => true,
                'message' => 'Settings saved successfully',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error saving settings: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete unit settings
     */
    public function deleteUnitSettings($periodebanpt, $kodeunit)
    {
        try {
            SettingBorangUI::deleteSettingsByUnit($periodebanpt, $kodeunit);

            return response()->json([
                'success' => true,
                'message' => 'Settings deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting settings: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete all settings for periode
     */
    public function deleteAllSettings($periodebanpt)
    {
        try {
            SettingBorangUI::deleteSettingsByPeriode($periodebanpt);

            return response()->json([
                'success' => true,
                'message' => 'All settings deleted successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting settings: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all mapping data for periode (units, editions, and settings in one request)
     */
    public function getMappingData($periodebanpt, $kodelevel = null)
    {
        try {
            // Default to universitas (1) if not specified
            $kodelevel = $kodelevel ?? 1;

            // Get units based on kodelevel from mutu.ms_unit
            $units = DB::connection('simmutu')
                ->table('mutu.ms_unit')
                ->select('kodeunit', 'namaunit', 'kodelevel')
                ->where('isaktif', 'Y')
                ->where('kodelevel', $kodelevel)
                ->orderBy('namaunit')
                ->get();

            // Get all active editions filtered by kodelevel from mutu.bp_banpt
            $editions = DB::connection('simmutu')
                ->table('mutu.bp_banpt')
                ->select('kodebanpt', 'namabanpt')
                ->where('isaktif', 'Y')
                ->where('kodelevel', $kodelevel)
                ->orderBy('kodebanpt')
                ->get();

            // Get all settings for this periode in one query
            $allSettings = SettingBorangUI::where('periodebanpt', $periodebanpt)
                ->select('kodeunit', 'kodebanpt')
                ->get();

            // Build mappings object
            $mappings = [];
            foreach ($allSettings as $setting) {
                $key = "{$setting->kodeunit}_{$setting->kodebanpt}";
                $mappings[$key] = true;
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'units' => $units,
                    'editions' => $editions,
                    'mappings' => $mappings,
                    'kodelevel' => $kodelevel,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching mapping data: ' . $e->getMessage(),
            ], 500);
        }
    }
}

