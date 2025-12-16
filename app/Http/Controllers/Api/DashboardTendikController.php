<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardTendikController extends Controller
{
    /**
     * Get dashboard data for Tenaga Kependidikan
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        try {
            // Temporary debug: Check actual idjenispegawai values
            $debugJenis = DB::connection('siakad')->select("
                SELECT DISTINCT p.idjenispegawai, COUNT(*) as jumlah
                FROM sdm.ms_pegawai p
                WHERE p.idtipepegbaru = 'TK'
                AND p.idstatusaktif = 'AA'
                AND p.idhubkerja IN ('H1', 'H2', 'H3', 'H4')
                GROUP BY p.idjenispegawai
                ORDER BY p.idjenispegawai
            ");

            $data = [
                'tendik_per_jenjang' => $this->getTendikPerJenjang(),
                'tendik_per_jenis' => $this->getTendikPerJenis(),
                'total_tendik' => $this->getTotalTendik(),
                'debug_jenis_kode' => $debugJenis, // Temporary: to see actual codes
            ];

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            Log::error('Error in DashboardTendikController: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memuat data dashboard tenaga kependidikan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get Tenaga Kependidikan per Jenjang Pendidikan
     *
     * @return array
     */
    private function getTendikPerJenjang()
    {
        // Filter yang benar berdasarkan data aktual:
        // - idtipepegbaru: 'TK' (Tenaga Kependidikan)
        // - idstatusaktif: 'AA' (Aktif Aktif)
        // - idhubkerja: 'H1', 'H2', 'H3', 'H4'
        $query = "
            SELECT 
                COALESCE(j.namasingkat, 'Tidak diketahui') as namasingkat,
                COUNT(p.idpegawai) as jumlah
            FROM sdm.ms_pegawai p
            LEFT JOIN sdm.lv_jenjangpendidikan j ON p.idpendidikan = j.idpendidikan
            WHERE p.idtipepegbaru = 'TK'
            AND p.idstatusaktif = 'AA'
            AND p.idhubkerja IN ('H1', 'H2', 'H3', 'H4')
            GROUP BY j.namasingkat
            ORDER BY jumlah DESC
        ";

        $result = DB::connection('siakad')->select($query);

        // Group SMA variants
        $smaVariants = ['SMA', 'SMK', 'MA', 'STM', 'SLTA'];
        $grouped = [];

        foreach ($result as $item) {
            $namasingkat = $item->namasingkat;
            $jumlah = (int) $item->jumlah;

            // Group all SMA variants into one
            if (in_array($namasingkat, $smaVariants)) {
                if (!isset($grouped['SMA'])) {
                    $grouped['SMA'] = 0;
                }
                $grouped['SMA'] += $jumlah;
            } else {
                if (!isset($grouped[$namasingkat])) {
                    $grouped[$namasingkat] = 0;
                }
                $grouped[$namasingkat] += $jumlah;
            }
        }

        // Convert to array format
        $output = [];
        foreach ($grouped as $namasingkat => $jumlah) {
            $output[] = [
                'namasingkat' => $namasingkat,
                'jumlah' => $jumlah
            ];
        }

        // Sort by jumlah descending
        usort($output, function ($a, $b) {
            return $b['jumlah'] - $a['jumlah'];
        });

        return $output;
    }

    /**
     * Get Tenaga Kependidikan per Jenis
     *
     * @return array
     */
    private function getTendikPerJenis()
    {
        // Filter yang benar berdasarkan data aktual:
        // - idtipepegbaru: 'TK' (Tenaga Kependidikan)
        // - idstatusaktif: 'AA' (Aktif Aktif)
        // - idhubkerja: 'H1', 'H2', 'H3', 'H4'
        $query = "
            SELECT 
                p.idjenispegawai,
                COUNT(p.idpegawai) as jumlah
            FROM sdm.ms_pegawai p
            WHERE p.idtipepegbaru = 'TK'
            AND p.idstatusaktif = 'AA'
            AND p.idhubkerja IN ('H1', 'H2', 'H3', 'H4')
            GROUP BY p.idjenispegawai
            ORDER BY jumlah DESC
        ";

        $result = DB::connection('siakad')->select($query);

        // Mapping kode jenis pegawai ke kategori
        // idjenispegawai di database adalah KODE (bukan angka 1-7)
        // Kode-kode ini di-group ke dalam 7 kategori + 1 kategori "Lainnya"

        // Definisi kategori dan kode-kodenya
        // TODO: Idealnya ini dari config, tapi untuk sementara hardcode dulu
        $kategoriKode = [
            '1' => ['P', 'PU', 'PUST'], // Pustakawan - sesuaikan dengan kode aktual
            '2' => ['L', 'LA', 'LAB'], // Laboran
            '3' => ['T', 'TE', 'TEK'], // Teknisi
            '4' => ['A', 'AN', 'ANA'], // Analis
            '5' => ['O', 'OP', 'OPR'], // Operator
            '6' => ['PR', 'PRO', 'PROG'], // Programmer
            '7' => ['AD', 'ADM', 'ADMIN'], // Administrasi
        ];

        $namaKategori = [
            '1' => 'Pustakawan',
            '2' => 'Laboran',
            '3' => 'Teknisi',
            '4' => 'Analis',
            '5' => 'Operator',
            '6' => 'Programmer',
            '7' => 'Administrasi',
        ];

        // Collect raw data by kode
        $dataByKode = [];
        foreach ($result as $item) {
            $kode = (string) $item->idjenispegawai;
            $jumlah = (int) $item->jumlah;
            $dataByKode[$kode] = $jumlah;
        }

        // Group by kategori
        $dataByKategori = [];
        foreach ($kategoriKode as $kategori => $kodes) {
            $total = 0;
            foreach ($kodes as $kode) {
                if (isset($dataByKode[$kode])) {
                    $total += $dataByKode[$kode];
                    unset($dataByKode[$kode]); // Remove processed
                }
            }
            if ($total > 0) {
                $dataByKategori[$kategori] = $total;
            }
        }

        // Sisa yang tidak masuk kategori 1-7 masuk ke "Lainnya"
        $lainnya = 0;
        foreach ($dataByKode as $kode => $jumlah) {
            $lainnya += $jumlah;
        }

        // Convert to output format
        $output = [];
        foreach ($dataByKategori as $kategori => $jumlah) {
            $output[] = [
                'jenis' => $namaKategori[$kategori],
                'jumlah' => $jumlah
            ];
        }

        // Tambahkan kategori "Lainnya" jika ada
        if ($lainnya > 0) {
            $output[] = [
                'jenis' => 'Lainnya',
                'jumlah' => $lainnya
            ];
        }

        // Sort by jumlah descending
        usort($output, function ($a, $b) {
            return $b['jumlah'] - $a['jumlah'];
        });

        return $output;
    }

    /**
     * Get Total Tenaga Kependidikan
     *
     * @return int
     */
    private function getTotalTendik()
    {
        // Filter yang benar berdasarkan data aktual:
        // - idtipepegbaru: 'TK' (Tenaga Kependidikan)
        // - idstatusaktif: 'AA' (Aktif Aktif)
        // - idhubkerja: 'H1', 'H2', 'H3', 'H4'
        $query = "
            SELECT COUNT(*) as total
            FROM sdm.ms_pegawai
            WHERE idtipepegbaru = 'TK'
            AND idstatusaktif = 'AA'
            AND idhubkerja IN ('H1', 'H2', 'H3', 'H4')
        ";

        $result = DB::connection('siakad')->selectOne($query);

        return (int) ($result->total ?? 0);
    }
}
