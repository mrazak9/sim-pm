<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ButirDataProviderService
{
    /**
     * Get data from external source (READ-ONLY)
     *
     * @param string $type Data source type
     * @param array $filters Filters to apply
     * @return Collection
     */
    public function getData(string $type, array $filters = []): Collection
    {
        try {
            return match ($type) {
                'dosen_aktif' => $this->getDosenAktif($filters),
                'dosen_per_prodi' => $this->getDosenPerProdi($filters),
                'mahasiswa_aktif' => $this->getMahasiswaAktif($filters),
                'mahasiswa_baru' => $this->getMahasiswaBaru($filters),
                'mahasiswa_lulus' => $this->getMahasiswaLulus($filters),
                'penelitian' => $this->getPenelitian($filters),
                'publikasi' => $this->getPublikasi($filters),
                'pengabdian' => $this->getPengabdian($filters),
                'kerjasama' => $this->getKerjasama($filters),
                default => collect()
            };
        } catch (\Exception $e) {
            Log::error('Failed to fetch data from external source', [
                'type' => $type,
                'filters' => $filters,
                'error' => $e->getMessage()
            ]);
            throw new \Exception("Gagal mengambil data dari sumber eksternal: {$e->getMessage()}");
        }
    }

    /**
     * Get dosen aktif from SIAKAD (READ-ONLY)
     *
     * @param array $filters
     * @return Collection
     */
    protected function getDosenAktif(array $filters): Collection
    {
        $query = DB::connection('siakad')  // Read-only connection
            ->table('sdm.ms_pegawai as p')
            ->leftJoin('sdm.lv_jenjangpendidikan as jp', 'p.idpendidikan', '=', 'jp.idpendidikan')
            ->leftJoin('sdm.ms_fungsional as f', 'p.idjfungsional', '=', 'f.idjfungsional')
            ->leftJoin('sdm.ms_unit as u', 'p.idunit', '=', 'u.idunit')
            ->whereIn('p.idtipepeg', ['D', 'AD'])
            ->where('p.idstatusaktif', 'AA')
            ->select([
                'p.nip',
                'p.namalengkap as nama',
                'p.nidn',
                'jp.namapendidikan as pendidikan',
                'f.jabatanfungsional as jabatan_fungsional',
                'u.namaunit as unit_kerja',
                'p.bidangkeahlian as bidang_keahlian',
                'p.email'
            ]);

        // Apply filters
        if (!empty($filters['prodi_kode'])) {
            $query->where('u.kodeunit', $filters['prodi_kode']);
        }

        return $query->get();  // SELECT only, no write operations
    }

    /**
     * Get dosen per prodi from SIAKAD (READ-ONLY)
     *
     * @param array $filters
     * @return Collection
     */
    protected function getDosenPerProdi(array $filters): Collection
    {
        $query = DB::connection('siakad')  // Read-only connection
            ->table('sdm.ms_pegawai as p')
            ->leftJoin('sdm.lv_jenjangpendidikan as jp', 'p.idpendidikan', '=', 'jp.idpendidikan')
            ->leftJoin('sdm.ms_fungsional as f', 'p.idjfungsional', '=', 'f.idjfungsional')
            ->leftJoin('sdm.ms_unit as u', 'p.idunit', '=', 'u.idunit')
            ->whereIn('p.idtipepeg', ['D', 'AD'])
            ->where('p.idstatusaktif', 'AA')
            ->select([
                'p.nip',
                'p.namalengkap as nama',
                'p.nidn',
                'jp.namapendidikan as pendidikan',
                'f.jabatanfungsional as jabatan_fungsional',
                'u.namaunit as unit_kerja',
                'u.kodeunit as kode_prodi',
                'p.bidangkeahlian as bidang_keahlian',
                'p.email'
            ]);

        // Filter by prodi is required for this type
        if (!empty($filters['prodi_kode'])) {
            $query->where('u.kodeunit', $filters['prodi_kode']);
        }

        return $query->get();  // SELECT only, no write operations
    }

    /**
     * Get mahasiswa aktif from SIAKAD (READ-ONLY)
     *
     * @param array $filters
     * @return Collection
     */
    protected function getMahasiswaAktif(array $filters): Collection
    {
        $query = DB::connection('siakad')  // Read-only connection
            ->table('akademik.ms_mahasiswa as m')
            ->leftJoin('akademik.ms_unit as u', 'm.idunit', '=', 'u.idunit')
            ->where('m.idstatusaktif', 'A')
            ->select([
                'm.nim',
                'm.nama',
                'm.jeniskelamin as jenis_kelamin',
                'm.tempatlahir as tempat_lahir',
                'm.tanggallahir as tanggal_lahir',
                'u.namaunit as program_studi',
                'u.kodeunit as kode_prodi',
                'm.angkatan',
                'm.email'
            ]);

        // Apply filters
        if (!empty($filters['prodi_kode'])) {
            $query->where('u.kodeunit', $filters['prodi_kode']);
        }

        if (!empty($filters['angkatan'])) {
            $query->where('m.angkatan', $filters['angkatan']);
        }

        return $query->get();  // SELECT only, no write operations
    }

    /**
     * Get mahasiswa baru from MUTU database (READ-ONLY)
     *
     * @param array $filters
     * @return Collection
     */
    protected function getMahasiswaBaru(array $filters): Collection
    {
        $query = DB::connection('mutu')  // Read-only connection
            ->table('mutu.mahasiswa_baru as mb')
            ->leftJoin('mutu.program_studi as ps', 'mb.prodi_id', '=', 'ps.id')
            ->select([
                'mb.nim',
                'mb.nama',
                'mb.jenis_kelamin',
                'ps.nama_prodi as program_studi',
                'ps.kode_prodi',
                'mb.tahun_masuk as angkatan',
                'mb.jalur_masuk',
                'mb.asal_sekolah'
            ]);

        // Apply filters
        if (!empty($filters['prodi_kode'])) {
            $query->where('ps.kode_prodi', $filters['prodi_kode']);
        }

        if (!empty($filters['tahun_masuk'])) {
            $query->where('mb.tahun_masuk', $filters['tahun_masuk']);
        }

        return $query->get();  // SELECT only, no write operations
    }

    /**
     * Get mahasiswa lulus from SIAKAD (READ-ONLY)
     *
     * @param array $filters
     * @return Collection
     */
    protected function getMahasiswaLulus(array $filters): Collection
    {
        $query = DB::connection('siakad')  // Read-only connection
            ->table('akademik.ms_mahasiswa as m')
            ->leftJoin('akademik.ms_unit as u', 'm.idunit', '=', 'u.idunit')
            ->where('m.idstatusaktif', 'L')
            ->select([
                'm.nim',
                'm.nama',
                'u.namaunit as program_studi',
                'u.kodeunit as kode_prodi',
                'm.angkatan',
                'm.tanggallulus as tanggal_lulus',
                'm.ipk',
                'm.lamakuliah as lama_studi'
            ]);

        // Apply filters
        if (!empty($filters['prodi_kode'])) {
            $query->where('u.kodeunit', $filters['prodi_kode']);
        }

        if (!empty($filters['tahun_lulus'])) {
            $query->whereYear('m.tanggallulus', $filters['tahun_lulus']);
        }

        return $query->get();  // SELECT only, no write operations
    }

    /**
     * Get penelitian data from SIAKAD (READ-ONLY)
     *
     * @param array $filters
     * @return Collection
     */
    protected function getPenelitian(array $filters): Collection
    {
        $query = DB::connection('siakad')  // Read-only connection
            ->table('gate.penelitian as p')
            ->leftJoin('sdm.ms_pegawai as peg', 'p.ketua_nip', '=', 'peg.nip')
            ->select([
                'p.id',
                'p.judul',
                'p.ketua_nip as nip_ketua',
                'peg.namalengkap as nama_ketua',
                'p.tahun',
                'p.sumber_dana',
                'p.jumlah_dana',
                'p.status'
            ]);

        // Apply filters
        if (!empty($filters['tahun'])) {
            $query->where('p.tahun', $filters['tahun']);
        }

        if (!empty($filters['status'])) {
            $query->where('p.status', $filters['status']);
        }

        return $query->get();  // SELECT only, no write operations
    }

    /**
     * Get publikasi data from SIAKAD (READ-ONLY)
     *
     * @param array $filters
     * @return Collection
     */
    protected function getPublikasi(array $filters): Collection
    {
        $query = DB::connection('siakad')  // Read-only connection
            ->table('gate.publikasi as pub')
            ->leftJoin('sdm.ms_pegawai as peg', 'pub.penulis_utama_nip', '=', 'peg.nip')
            ->select([
                'pub.id',
                'pub.judul',
                'pub.penulis_utama_nip as nip_penulis',
                'peg.namalengkap as nama_penulis',
                'pub.tahun',
                'pub.jenis_publikasi',
                'pub.nama_jurnal',
                'pub.penerbit',
                'pub.url'
            ]);

        // Apply filters
        if (!empty($filters['tahun'])) {
            $query->where('pub.tahun', $filters['tahun']);
        }

        if (!empty($filters['jenis_publikasi'])) {
            $query->where('pub.jenis_publikasi', $filters['jenis_publikasi']);
        }

        return $query->get();  // SELECT only, no write operations
    }

    /**
     * Get pengabdian data from SIAKAD (READ-ONLY)
     *
     * @param array $filters
     * @return Collection
     */
    protected function getPengabdian(array $filters): Collection
    {
        $query = DB::connection('siakad')  // Read-only connection
            ->table('gate.pengabdian as peng')
            ->leftJoin('sdm.ms_pegawai as peg', 'peng.ketua_nip', '=', 'peg.nip')
            ->select([
                'peng.id',
                'peng.judul',
                'peng.ketua_nip as nip_ketua',
                'peg.namalengkap as nama_ketua',
                'peng.tahun',
                'peng.lokasi',
                'peng.mitra',
                'peng.status'
            ]);

        // Apply filters
        if (!empty($filters['tahun'])) {
            $query->where('peng.tahun', $filters['tahun']);
        }

        if (!empty($filters['status'])) {
            $query->where('peng.status', $filters['status']);
        }

        return $query->get();  // SELECT only, no write operations
    }

    /**
     * Get kerjasama data from SIAKAD (READ-ONLY)
     *
     * @param array $filters
     * @return Collection
     */
    protected function getKerjasama(array $filters): Collection
    {
        $query = DB::connection('siakad')  // Read-only connection
            ->table('gate.kerjasama as ks')
            ->select([
                'ks.id',
                'ks.judul',
                'ks.mitra',
                'ks.jenis_kerjasama',
                'ks.tingkat',
                'ks.tanggal_mulai',
                'ks.tanggal_berakhir',
                'ks.status',
                'ks.manfaat'
            ]);

        // Apply filters
        if (!empty($filters['tahun'])) {
            $query->whereYear('ks.tanggal_mulai', $filters['tahun']);
        }

        if (!empty($filters['jenis_kerjasama'])) {
            $query->where('ks.jenis_kerjasama', $filters['jenis_kerjasama']);
        }

        if (!empty($filters['tingkat'])) {
            $query->where('ks.tingkat', $filters['tingkat']);
        }

        if (!empty($filters['status'])) {
            $query->where('ks.status', $filters['status']);
        }

        return $query->get();  // SELECT only, no write operations
    }
}
