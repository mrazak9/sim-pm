<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DataSourceController extends Controller
{
    /**
     * Get available data source types.
     */
    public function index(): JsonResponse
    {
        $dataSources = [
            [
                'type' => 'dosen_aktif',
                'name' => 'Dosen Aktif',
                'description' => 'Data dosen aktif dari SIAKAD (semua prodi)',
                'connection' => 'siakad',
                'schema' => 'sdm',
            ],
            [
                'type' => 'dosen_per_prodi',
                'name' => 'Dosen Per Program Studi',
                'description' => 'Data dosen aktif per program studi dari SIAKAD',
                'connection' => 'siakad',
                'schema' => 'sdm',
                'requires_prodi' => true,
            ],
            [
                'type' => 'mahasiswa_aktif',
                'name' => 'Mahasiswa Aktif',
                'description' => 'Data mahasiswa aktif dari SIAKAD',
                'connection' => 'siakad',
                'schema' => 'akademik',
            ],
            [
                'type' => 'mahasiswa_baru',
                'name' => 'Mahasiswa Baru',
                'description' => 'Data mahasiswa baru dari database MUTU',
                'connection' => 'mutu',
                'schema' => 'mutu',
            ],
            [
                'type' => 'mahasiswa_lulus',
                'name' => 'Mahasiswa Lulus',
                'description' => 'Data mahasiswa lulus dari SIAKAD',
                'connection' => 'siakad',
                'schema' => 'akademik',
            ],
            [
                'type' => 'penelitian',
                'name' => 'Penelitian',
                'description' => 'Data penelitian dosen dari GATE',
                'connection' => 'siakad',
                'schema' => 'gate',
            ],
            [
                'type' => 'publikasi',
                'name' => 'Publikasi',
                'description' => 'Data publikasi ilmiah dari GATE',
                'connection' => 'siakad',
                'schema' => 'gate',
            ],
            [
                'type' => 'pengabdian',
                'name' => 'Pengabdian Masyarakat',
                'description' => 'Data pengabdian masyarakat dari GATE',
                'connection' => 'siakad',
                'schema' => 'gate',
            ],
            [
                'type' => 'kerjasama',
                'name' => 'Kerjasama',
                'description' => 'Data kerjasama institusi dari GATE',
                'connection' => 'siakad',
                'schema' => 'gate',
            ],
        ];

        return response()->json([
            'success' => true,
            'message' => 'Data source types berhasil diambil',
            'data' => $dataSources,
        ]);
    }

    /**
     * Get available fields for a data source type.
     */
    public function getFields(string $type): JsonResponse
    {
        $fields = match ($type) {
            'dosen_aktif', 'dosen_per_prodi' => [
                ['name' => 'nip', 'label' => 'NIP', 'type' => 'string'],
                ['name' => 'nama', 'label' => 'Nama Lengkap', 'type' => 'string'],
                ['name' => 'nidn', 'label' => 'NIDN', 'type' => 'string'],
                ['name' => 'pendidikan', 'label' => 'Pendidikan Terakhir', 'type' => 'string'],
                ['name' => 'jabatan_fungsional', 'label' => 'Jabatan Fungsional', 'type' => 'string'],
                ['name' => 'unit_kerja', 'label' => 'Unit Kerja', 'type' => 'string'],
                ['name' => 'bidang_keahlian', 'label' => 'Bidang Keahlian', 'type' => 'string'],
                ['name' => 'email', 'label' => 'Email', 'type' => 'string'],
            ],
            'mahasiswa_aktif' => [
                ['name' => 'nim', 'label' => 'NIM', 'type' => 'string'],
                ['name' => 'nama', 'label' => 'Nama Lengkap', 'type' => 'string'],
                ['name' => 'jenis_kelamin', 'label' => 'Jenis Kelamin', 'type' => 'string'],
                ['name' => 'tempat_lahir', 'label' => 'Tempat Lahir', 'type' => 'string'],
                ['name' => 'tanggal_lahir', 'label' => 'Tanggal Lahir', 'type' => 'date'],
                ['name' => 'program_studi', 'label' => 'Program Studi', 'type' => 'string'],
                ['name' => 'kode_prodi', 'label' => 'Kode Prodi', 'type' => 'string'],
                ['name' => 'angkatan', 'label' => 'Angkatan', 'type' => 'string'],
                ['name' => 'email', 'label' => 'Email', 'type' => 'string'],
            ],
            'mahasiswa_baru' => [
                ['name' => 'nim', 'label' => 'NIM', 'type' => 'string'],
                ['name' => 'nama', 'label' => 'Nama Lengkap', 'type' => 'string'],
                ['name' => 'jenis_kelamin', 'label' => 'Jenis Kelamin', 'type' => 'string'],
                ['name' => 'program_studi', 'label' => 'Program Studi', 'type' => 'string'],
                ['name' => 'kode_prodi', 'label' => 'Kode Prodi', 'type' => 'string'],
                ['name' => 'angkatan', 'label' => 'Angkatan', 'type' => 'string'],
                ['name' => 'jalur_masuk', 'label' => 'Jalur Masuk', 'type' => 'string'],
                ['name' => 'asal_sekolah', 'label' => 'Asal Sekolah', 'type' => 'string'],
            ],
            'mahasiswa_lulus' => [
                ['name' => 'nim', 'label' => 'NIM', 'type' => 'string'],
                ['name' => 'nama', 'label' => 'Nama Lengkap', 'type' => 'string'],
                ['name' => 'program_studi', 'label' => 'Program Studi', 'type' => 'string'],
                ['name' => 'kode_prodi', 'label' => 'Kode Prodi', 'type' => 'string'],
                ['name' => 'angkatan', 'label' => 'Angkatan', 'type' => 'string'],
                ['name' => 'tanggal_lulus', 'label' => 'Tanggal Lulus', 'type' => 'date'],
                ['name' => 'ipk', 'label' => 'IPK', 'type' => 'decimal'],
                ['name' => 'lama_studi', 'label' => 'Lama Studi (bulan)', 'type' => 'integer'],
            ],
            'penelitian' => [
                ['name' => 'id', 'label' => 'ID', 'type' => 'integer'],
                ['name' => 'judul', 'label' => 'Judul Penelitian', 'type' => 'string'],
                ['name' => 'nip_ketua', 'label' => 'NIP Ketua', 'type' => 'string'],
                ['name' => 'nama_ketua', 'label' => 'Nama Ketua', 'type' => 'string'],
                ['name' => 'tahun', 'label' => 'Tahun', 'type' => 'string'],
                ['name' => 'sumber_dana', 'label' => 'Sumber Dana', 'type' => 'string'],
                ['name' => 'jumlah_dana', 'label' => 'Jumlah Dana', 'type' => 'decimal'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'string'],
            ],
            'publikasi' => [
                ['name' => 'id', 'label' => 'ID', 'type' => 'integer'],
                ['name' => 'judul', 'label' => 'Judul Publikasi', 'type' => 'string'],
                ['name' => 'nip_penulis', 'label' => 'NIP Penulis Utama', 'type' => 'string'],
                ['name' => 'nama_penulis', 'label' => 'Nama Penulis Utama', 'type' => 'string'],
                ['name' => 'tahun', 'label' => 'Tahun', 'type' => 'string'],
                ['name' => 'jenis_publikasi', 'label' => 'Jenis Publikasi', 'type' => 'string'],
                ['name' => 'nama_jurnal', 'label' => 'Nama Jurnal', 'type' => 'string'],
                ['name' => 'penerbit', 'label' => 'Penerbit', 'type' => 'string'],
                ['name' => 'url', 'label' => 'URL', 'type' => 'string'],
            ],
            'pengabdian' => [
                ['name' => 'id', 'label' => 'ID', 'type' => 'integer'],
                ['name' => 'judul', 'label' => 'Judul Pengabdian', 'type' => 'string'],
                ['name' => 'nip_ketua', 'label' => 'NIP Ketua', 'type' => 'string'],
                ['name' => 'nama_ketua', 'label' => 'Nama Ketua', 'type' => 'string'],
                ['name' => 'tahun', 'label' => 'Tahun', 'type' => 'string'],
                ['name' => 'lokasi', 'label' => 'Lokasi', 'type' => 'string'],
                ['name' => 'mitra', 'label' => 'Mitra', 'type' => 'string'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'string'],
            ],
            'kerjasama' => [
                ['name' => 'id', 'label' => 'ID', 'type' => 'integer'],
                ['name' => 'judul', 'label' => 'Judul Kerjasama', 'type' => 'string'],
                ['name' => 'mitra', 'label' => 'Mitra', 'type' => 'string'],
                ['name' => 'jenis_kerjasama', 'label' => 'Jenis Kerjasama', 'type' => 'string'],
                ['name' => 'tingkat', 'label' => 'Tingkat', 'type' => 'string'],
                ['name' => 'tanggal_mulai', 'label' => 'Tanggal Mulai', 'type' => 'date'],
                ['name' => 'tanggal_berakhir', 'label' => 'Tanggal Berakhir', 'type' => 'date'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'string'],
                ['name' => 'manfaat', 'label' => 'Manfaat', 'type' => 'string'],
            ],
            default => [],
        };

        if (empty($fields)) {
            return response()->json([
                'success' => false,
                'message' => 'Data source type tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Fields berhasil diambil',
            'data' => [
                'type' => $type,
                'fields' => $fields,
            ],
        ]);
    }
}
