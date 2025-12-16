<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Dosen extends Model
{
    /**
     * ⚠️ FILTER WAJIB untuk semua query dosen:
     * - idtipepeg IN ('D', 'AD') - Hanya dosen
     * - idstatusaktif = 'AA' - Hanya yang aktif
     */

    /**
     * Load Dosen per Jenjang Pendidikan
     * 
     * @return array
     */
    public static function dosenPerJenjangPendidikan()
    {
        $query = "
            SELECT 
                jp.idpendidikan,
                jp.namapendidikan,
                COUNT(p.idpegawai) as jumlah_dosen
            FROM sdm.ms_pegawai p
            LEFT JOIN sdm.lv_jenjangpendidikan jp ON p.idpendidikan = jp.idpendidikan
            WHERE p.idtipepeg IN ('D', 'AD')
            AND p.idstatusaktif = 'AA'
            GROUP BY jp.idpendidikan, jp.namapendidikan
            ORDER BY jp.urutan
        ";

        return DB::connection('siakad')->select($query);
    }

    /**
     * Load Dosen per Jabatan Fungsional
     * 
     * @return array
     */
    public static function dosenPerJabatanFungsional()
    {
        $query = "
            SELECT 
                f.idjfungsional,
                f.jabatanfungsional,
                COUNT(p.idpegawai) as jumlah_dosen
            FROM sdm.ms_pegawai p
            LEFT JOIN sdm.ms_fungsional f ON p.idjfungsional = f.idjfungsional
            WHERE p.idtipepeg IN ('D', 'AD')
            AND p.idstatusaktif = 'AA'
            GROUP BY f.idjfungsional, f.jabatanfungsional
            ORDER BY f.idjfungsional
        ";

        return DB::connection('siakad')->select($query);
    }

    /**
     * Load Kehadiran Dosen per Prodi
     * 
     * @param string|null $periode
     * @return array
     */
    public static function kehadiranDosenPerProdi($periode = null)
    {
        $query = "
            SELECT 
                k.periode,
                k.kodeunit,
                k.avghadir,
                u.namaunit,
                u.namasingkat
            FROM mutu.db_kehadiranperprodi k
            LEFT JOIN gate.ms_unit u ON k.kodeunit = u.kodeunit
            WHERE 1=1
        ";

        $params = [];
        if ($periode) {
            $query .= " AND k.periode = ?";
            $params[] = $periode;
        }

        $query .= " ORDER BY k.periode DESC, k.avghadir DESC";

        return DB::connection('siakad')->select($query, $params);
    }

    /**
     * Load Kehadiran Dosen per Individu (Top 25)
     * 
     * @param string|null $periode
     * @return array
     */
    public static function kehadiranDosenPerIndividu($periode = null)
    {
        $query = "
            SELECT 
                k.periode,
                k.nipdosen,
                k.namalengkap,
                k.avghadir
            FROM mutu.db_kehadiranperdosen k
            WHERE 1=1
        ";

        $params = [];
        if ($periode) {
            $query .= " AND k.periode = ?";
            $params[] = $periode;
        }

        $query .= " ORDER BY k.periode DESC, k.avghadir DESC LIMIT 25";

        return DB::connection('siakad')->select($query, $params);
    }

    /**
     * Load Jumlah Dosen per Prodi
     * 
     * @return array
     */
    public static function jumlahDosenPerProdi()
    {
        $query = "
            SELECT 
                su.kodeunit,
                su.namaunit,
                su.namasingkat,
                COUNT(p.idpegawai) as jumlah_dosen
            FROM sdm.ms_pegawai p
            INNER JOIN sdm.ms_unit su ON p.idunit = su.idunit
            WHERE p.idtipepeg IN ('D', 'AD')
            AND p.idstatusaktif = 'AA'
            AND su.kodeunit IS NOT NULL
            AND su.isakademik = 'Y'
            GROUP BY su.kodeunit, su.namaunit, su.namasingkat
            ORDER BY jumlah_dosen DESC
        ";

        return DB::connection('siakad')->select($query);
    }

    /**
     * Load Jumlah Mahasiswa per Prodi (untuk rasio)
     * 
     * @return array
     */
    public static function jumlahMahasiswaPerProdi()
    {
        $query = "
            SELECT 
                periode,
                kodeunit,
                jumlahmhs as jumlah_mahasiswa
            FROM mutu.db_jmlmhsprodi
            ORDER BY periode DESC, kodeunit
        ";

        return DB::connection('siakad')->select($query);
    }

    /**
     * Load Total Dosen Universitas
     * 
     * @return int
     */
    public static function totalDosenUniversitas()
    {
        $query = "
            SELECT COUNT(*) as total
            FROM sdm.ms_pegawai
            WHERE idtipepeg IN ('D', 'AD')
            AND idstatusaktif = 'AA'
        ";

        $result = DB::connection('siakad')->selectOne($query);
        return $result ? $result->total : 0;
    }

    /**
     * Load Total Mahasiswa Universitas (untuk rasio)
     * 
     * @return int
     */
    public static function totalMahasiswaUniversitas()
    {
        $query = "
            SELECT count as total
            FROM mutu.db_studentbody
            ORDER BY periode DESC
            LIMIT 1
        ";

        $result = DB::connection('siakad')->selectOne($query);
        return $result ? $result->total : 0;
    }

    /**
     * Load Daftar Periode
     * 
     * @return array
     */
    public static function daftarPeriode()
    {
        $query = "
            SELECT DISTINCT periode
            FROM mutu.db_kehadiranperprodi
            ORDER BY periode DESC
        ";

        return DB::connection('siakad')->select($query);
    }

    /**
     * Load Semua Unit (untuk mapping)
     * 
     * @return array
     */
    public static function semuaUnit()
    {
        $query = "
            SELECT 
                kodeunit,
                namaunit,
                namasingkat,
                level,
                isakademik
            FROM sdm.ms_unit
            WHERE isakademik = 'Y'
            ORDER BY level, kodeunit
        ";

        return DB::connection('siakad')->select($query);
    }

    /**
     * Load Mapping Kode Unit SDM ke SIAKAD
     * 
     * @return array
     */
    public static function mappingKodeUnit()
    {
        $query = "
            SELECT 
                su.idunit,
                su.kodeunit as kodeunit_sdm,
                su.namaunit as namaunit_sdm,
                gu.kodeunit as kodeunit_siakad,
                gu.namaunit as namaunit_siakad
            FROM sdm.ms_unit su
            LEFT JOIN gate.ms_unit gu ON su.kodeunit = gu.kodeunit
            WHERE gu.kodeunit IS NOT NULL
            ORDER BY su.kodeunit
        ";

        return DB::connection('siakad')->select($query);
    }

    /**
     * Get current periode from akademik.ms_periode
     * 
     * @return string|null
     */
    public static function getCurrentPeriode()
    {
        $query = "
            SELECT periode 
            FROM akademik.ms_periode 
            ORDER BY periode DESC 
            LIMIT 1
        ";
        $result = DB::connection('siakad')->selectOne($query);
        return $result ? $result->periode : null;
    }
}
