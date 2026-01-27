<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PenilaianBorangController extends Controller
{
    public function index(Request $request)
    {
        try {
            $periodebanpt = $request->input('periodebanpt') ?: $this->getLastActivePeriode();
            $kodeunit = $request->input('kodeunit') ?: $this->getFirstUnit();
            $kodebanpt = $request->input('kodebanpt');

            $query = DB::connection('simmutu')
                ->table('mutu.sm_assessor as a')
                ->leftJoin('mutu.ms_unit as u', 'a.kodeunit', '=', 'u.kodeunit');

            $query->select(
                'a.periodebanpt',
                'a.kodeunit',
                'a.idpegawai',
                'a.jabatan',
                'a.isselesai',
                'a.keterangan',
                'u.namaunit',
                'a.namapegawai as namalengkap'
            );

            if ($periodebanpt) {
                $query->where('a.periodebanpt', $periodebanpt);
            }
            if ($kodeunit) {
                $query->where('a.kodeunit', $kodeunit);
            }

            $rows = $query->orderBy('a.namapegawai')->get();

            $data = $rows->map(function ($row) {
                $status = ($row->isselesai === 'Y') ? 'Selesai' : 'Belum';

                return [
                    'periodebanpt' => $row->periodebanpt,
                    'kodeunit' => $row->kodeunit,
                    'idpegawai' => $row->idpegawai,
                    'namapegawai' => $row->namalengkap,
                    'namaunit' => $row->namaunit,
                    'jabatan' => $this->mapJabatan($row->jabatan),
                    'keterangan' => $status,
                    'catatan' => $row->keterangan,
                    'key' => "{$row->periodebanpt}|{$row->kodeunit}|{$row->idpegawai}",
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $data,
                'filters' => [
                    'periodebanpt' => $periodebanpt,
                    'kodeunit' => $kodeunit,
                    'kodebanpt' => $kodebanpt,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get penilaian borang list', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil daftar penilaian borang',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function getPeriodeList()
    {
        try {
            $periode = DB::connection('simmutu')
                ->table('mutu.bp_periodebanpt')
                ->select('periodebanpt', 'namaperiodebanpt')
                ->where('isaktif', 'Y')
                ->orderBy('periodebanpt', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $periode,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get periode list', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil daftar periode',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function getUnitList()
    {
        return response()->json([
            'success' => false,
            'message' => 'Gunakan endpoint /api/ms-unit/prodi-list',
        ], 410);
    }

    public function getSpmiList(Request $request)
    {
        try {
            $kodeunit = $request->input('kodeunit');

            $unitLevel = null;
            if ($kodeunit) {
                $unitLevel = DB::connection('simmutu')
                    ->table('mutu.ms_unit')
                    ->where('kodeunit', $kodeunit)
                    ->value('kodelevel');
            }

            $query = DB::connection('simmutu')
                ->table('mutu.bp_banpt')
                ->select('kodebanpt', 'namabanpt', 'kodelevel')
                ->where('isaktif', 'Y');

            if ($unitLevel) {
                $query->where('kodelevel', $unitLevel);
            }

            $spmi = $query->orderBy('kodebanpt')->get();

            return response()->json([
                'success' => true,
                'data' => $spmi,
                'meta' => [
                    'unit_level' => $unitLevel,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get spmi list', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil daftar SPMI',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function getDetail(Request $request)
    {
        try {
            $periodebanpt = $request->input('periodebanpt');
            $kodeunit = $request->input('kodeunit');
            $idpegawai = $request->input('idpegawai');
            $kodebanpt = $request->input('kodebanpt');

            if (!$periodebanpt || !$kodeunit || !$idpegawai || !$kodebanpt) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter penilaian tidak lengkap.',
                ], 422);
            }

            $kodespmiList = DB::connection('simmutu')
                ->table('mutu.sm_spmi')
                ->where('kodebanpt', $kodebanpt)
                ->pluck('kodespmi')
                ->filter()
                ->values()
                ->all();

            if (count($kodespmiList) === 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Edisi penilaian tidak ditemukan.',
                ], 404);
            }

            $periode = DB::connection('simmutu')
                ->table('mutu.bp_periodebanpt')
                ->select('periodebanpt', 'namaperiodebanpt', 'tglawalnilai', 'tglakhirnilai')
                ->where('periodebanpt', $periodebanpt)
                ->first();

            $unit = DB::connection('simmutu')
                ->table('mutu.ms_unit')
                ->select('kodeunit', 'namaunit')
                ->where('kodeunit', $kodeunit)
                ->first();

            $banpt = DB::connection('simmutu')
                ->table('mutu.bp_banpt')
                ->select('kodebanpt', 'namabanpt', 'program', 'kodejenisbuku', 'jenisedisi')
                ->where('kodebanpt', $kodebanpt)
                ->first();

            $spmiList = DB::connection('simmutu')
                ->table('mutu.sm_spmi')
                ->select('kodespmi', 'namaspmi')
                ->whereIn('kodespmi', $kodespmiList)
                ->orderBy('kodespmi')
                ->get();

            $pegawaiName = $this->getPegawaiName($idpegawai);

            $butir = DB::connection('simmutu')
                ->table('mutu.sm_butirspmi as sb')
                ->leftJoin('mutu.sm_nilai as sn', function ($join) use ($periodebanpt, $kodeunit, $idpegawai) {
                    $join->on('sb.kodespmi', '=', 'sn.kodespmi')
                        ->on('sb.nobutirspmi', '=', 'sn.nobutirspmi')
                        ->where('sn.periodebanpt', $periodebanpt)
                        ->where('sn.kodeunit', $kodeunit)
                        ->where('sn.idpegawai', $idpegawai);
                })
                ->select(
                    'sb.kodespmi',
                    'sb.nobutirspmi',
                    'sb.level',
                    'sb.butirspmi',
                    'sb.aspeknilai',
                    'sb.bobot',
                    'sn.nilaiskor',
                    'sn.nilai',
                    'sn.isselesai'
                )
                ->whereIn('sb.kodespmi', $kodespmiList)
                ->orderBy('sb.kodespmi', 'asc')
                ->orderBy('sb.nobutirspmi', 'asc')
                ->get();

            $data = $butir->map(function ($row) {
                return [
                    'kodespmi' => $row->kodespmi,
                    'nobutirspmi' => $row->nobutirspmi,
                    'level' => (int) $row->level,
                    'butirspmi' => $row->butirspmi,
                    'aspeknilai' => $row->aspeknilai,
                    'bobot' => $row->bobot,
                    'nilaiskor' => $row->nilaiskor,
                    'nilai' => $row->nilai,
                    'isselesai' => $row->isselesai,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'periode' => $periode,
                    'unit' => $unit,
                    'banpt' => $banpt,
                    'spmi' => $spmiList,
                    'pegawai' => [
                        'idpegawai' => $idpegawai,
                        'namalengkap' => $pegawaiName,
                    ],
                    'kodespmi' => $kodespmiList,
                    'butir' => $data,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get penilaian borang detail', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail penilaian borang',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function getPegawaiNames(Request $request)
    {
        try {
            $ids = $request->input('ids', []);
            if (!is_array($ids)) {
                $ids = [];
            }
            $ids = array_values(array_unique(array_filter($ids, function ($value) {
                return $value !== null && $value !== '';
            })));

            if (count($ids) === 0) {
                return response()->json([
                    'success' => true,
                    'data' => [],
                ]);
            }

            $source = $this->getPegawaiSource();
            if (!$source) {
                return response()->json([
                    'success' => true,
                    'data' => [],
                ]);
            }

            $query = DB::connection('simmutu')
                ->table($source['table'])
                ->whereIn($source['key'], $ids);

            if ($source['table'] === 'sdm.ms_pegawai') {
                $query->select(
                    DB::raw("{$source['key']} as idpegawai"),
                    DB::raw("TRIM(BOTH ' ' FROM CONCAT_WS(' ', gelardepan, namadepan, namatengah, namabelakang, gelarbelakang)) as namalengkap")
                );
            } else {
                $query->select(DB::raw("{$source['key']} as idpegawai"), 'namalengkap');
            }

            $rows = $query->get();

            $data = [];
            foreach ($rows as $row) {
                $data[$row->idpegawai] = $row->namalengkap;
            }

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get pegawai names', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil nama pegawai',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function getButirDetail(Request $request)
    {
        try {
            $periodebanpt = $request->input('periodebanpt');
            $kodeunit = $request->input('kodeunit');
            $idpegawai = $request->input('idpegawai');
            $kodespmi = $request->input('kodespmi');
            $nobutirspmi = $request->input('nobutirspmi');

            if (!$periodebanpt || !$kodeunit || !$idpegawai || !$kodespmi || !$nobutirspmi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter butir tidak lengkap.',
                ], 422);
            }

            $butir = DB::connection('simmutu')
                ->table('mutu.sm_butirspmi')
                ->select(
                    'kodespmi',
                    'nobutirspmi',
                    'level',
                    'butirspmi',
                    'aspeknilai',
                    'bobot',
                    'sumberdata',
                    'rumus',
                    'keterangan'
                )
                ->where('kodespmi', $kodespmi)
                ->where('nobutirspmi', $nobutirspmi)
                ->first();

            if (!$butir) {
                return response()->json([
                    'success' => false,
                    'message' => 'Butir penilaian tidak ditemukan.',
                ], 404);
            }

            $nilai = DB::connection('simmutu')
                ->table('mutu.sm_nilai')
                ->select('nilaiskor', 'nilai', 'isselesai')
                ->where('periodebanpt', $periodebanpt)
                ->where('kodeunit', $kodeunit)
                ->where('idpegawai', $idpegawai)
                ->where('kodespmi', $kodespmi)
                ->where('nobutirspmi', $nobutirspmi)
                ->first();

            return response()->json([
                'success' => true,
                'data' => [
                    'butir' => $butir,
                    'nilai' => $nilai,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get penilaian butir detail', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil detail butir penilaian',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    private function getLastActivePeriode(): ?string
    {
        $row = DB::connection('simmutu')
            ->table('mutu.bp_periodebanpt')
            ->select('periodebanpt')
            ->where('isaktif', 'Y')
            ->orderBy('periodebanpt', 'desc')
            ->first();

        return $row?->periodebanpt;
    }

    private function getFirstUnit(): ?string
    {
        $row = DB::connection('simmutu')
            ->table('mutu.ms_unit')
            ->select('kodeunit')
            ->orderBy('namaunit')
            ->first();

        return $row?->kodeunit;
    }

    private function mapJabatan(?string $jabatan): string
    {
        if ($jabatan === 'K') {
            return 'Ketua';
        }
        if ($jabatan === 'A') {
            return 'Anggota';
        }
        return $jabatan ?: '-';
    }

    private function tableExists(string $schema, string $table): bool
    {
        return DB::connection('simmutu')
            ->table('information_schema.tables')
            ->where('table_schema', $schema)
            ->where('table_name', $table)
            ->exists();
    }

    private function getPegawaiSource(): ?array
    {
        if ($this->tableExists('sdm', 'ms_pegawai')) {
            return [
                'table' => 'sdm.ms_pegawai',
                'key' => 'idpegawai',
            ];
        }
        if ($this->tableExists('sdm', 'v_pegawai')) {
            return [
                'table' => 'sdm.v_pegawai',
                'key' => 'idpegawai',
            ];
        }

        return null;
    }

    private function getPegawaiName($idpegawai): ?string
    {
        $source = $this->getPegawaiSource();
        if (!$source || !$idpegawai) {
            return null;
        }

        $query = DB::connection('simmutu')
            ->table($source['table'])
            ->where($source['key'], $idpegawai);

        if ($source['table'] === 'sdm.ms_pegawai') {
            return $query->value(DB::raw("TRIM(BOTH ' ' FROM CONCAT_WS(' ', gelardepan, namadepan, namatengah, namabelakang, gelarbelakang))"));
        }

        return $query->value('namalengkap');
    }
}

