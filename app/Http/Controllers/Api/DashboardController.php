<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\Unit;
use App\Models\AkademikSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get dashboard home data
     */
    public function index(Request $request)
    {
        try {
            // Get current periode
            $currentPeriode = AkademikSetting::getLastPeriode();

            // Get all dashboard data
            $data = [
                'periode_aktif' => $currentPeriode,
                'student_body' => Mahasiswa::studentBody(),
                'mahasiswa_asal' => Mahasiswa::mhsAsal(),
                'mahasiswa_baru_fakultas' => Mahasiswa::mabafak(),
                'mahasiswa_baru_prodi' => Mahasiswa::mabaprodi(),
                'lulusan_fakultas' => Mahasiswa::lulusan(),
                'lulusan_prodi' => Mahasiswa::lulusanprodi(),
                'fakultas_list' => Unit::a_fakultasSia(),
                'prodi_list' => Unit::a_prodiSia(),
            ];

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data dashboard',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get student body statistics
     */
    public function studentBody()
    {
        try {
            $data = Mahasiswa::studentBody();

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data student body',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get mahasiswa by province
     */
    public function mahasiswaAsal()
    {
        try {
            $data = Mahasiswa::mhsAsal();

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data mahasiswa per provinsi',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get mahasiswa baru per fakultas
     */
    public function mahasiswaBaruFakultas()
    {
        try {
            $data = Mahasiswa::mabafak();

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data mahasiswa baru per fakultas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get mahasiswa baru per prodi
     */
    public function mahasiswaBaruProdi()
    {
        try {
            $data = Mahasiswa::mabaprodi();

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data mahasiswa baru per prodi',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get lulusan per fakultas
     */
    public function lulusanFakultas()
    {
        try {
            $data = Mahasiswa::lulusan();

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data lulusan per fakultas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get lulusan per prodi
     */
    public function lulusanProdi()
    {
        try {
            $data = Mahasiswa::lulusanprodi();

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data lulusan per prodi',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test SDM database connection
     */
    public function testSdmConnection()
    {
        try {
            // Test connection to siakad with sdm schema
            $result = DB::connection('siakad')->select("SELECT current_schema()");

            // Check if sdm schema exists
            $schemaCheck = DB::connection('siakad')->selectOne("
                SELECT schema_name 
                FROM information_schema.schemata 
                WHERE schema_name = 'sdm'
            ");

            // Check ms_pegawai table
            $tableCheck = DB::connection('siakad')->selectOne("
                SELECT table_name 
                FROM information_schema.tables 
                WHERE table_schema = 'sdm' 
                AND table_name = 'ms_pegawai'
            ");

            // Count dosen
            $count = DB::connection('siakad')->selectOne("
                SELECT COUNT(*) as total 
                FROM sdm.ms_pegawai 
                WHERE idtipepeg IN ('D', 'AD') 
                AND idstatusaktif = 'AA'
            ");

            return response()->json([
                'success' => true,
                'message' => 'SDM connection successful',
                'data' => [
                    'current_schema' => $result[0]->current_schema ?? null,
                    'sdm_schema_exists' => !empty($schemaCheck),
                    'ms_pegawai_exists' => !empty($tableCheck),
                    'total_dosen' => $count->total ?? 0,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'SDM connection failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get dashboard dosen data
     */
    public function dosen(Request $request)
    {
        try {
            // Get current periode
            $currentPeriode = Dosen::getCurrentPeriode();
            $periode = $request->input('periode', $currentPeriode);

            // Get all dosen data
            $data = [
                'periode_aktif' => $currentPeriode,
                'periode_selected' => $periode,
                'dosen_per_jenjang' => Dosen::dosenPerJenjangPendidikan(),
                'dosen_per_jabatan' => Dosen::dosenPerJabatanFungsional(),
                'kehadiran_per_prodi' => Dosen::kehadiranDosenPerProdi($periode),
                'kehadiran_per_dosen' => Dosen::kehadiranDosenPerIndividu($periode),
                'jumlah_dosen_per_prodi' => Dosen::jumlahDosenPerProdi(),
                'jumlah_mahasiswa_per_prodi' => Dosen::jumlahMahasiswaPerProdi(),
                'total_dosen' => Dosen::totalDosenUniversitas(),
                'total_mahasiswa' => Dosen::totalMahasiswaUniversitas(),
                'daftar_periode' => Dosen::daftarPeriode(),
                'semua_unit' => Dosen::semuaUnit(),
                'mapping_unit' => Dosen::mappingKodeUnit(),
            ];

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data dashboard dosen',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
