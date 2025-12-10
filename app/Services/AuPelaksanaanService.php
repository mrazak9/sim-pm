<?php

namespace App\Services;

use App\Repositories\AuPelaksanaanRepository;
use App\Repositories\AuLaporanAuditRepository;

class AuPelaksanaanService
{
    protected $repository;
    protected $laporanRepository;

    public function __construct(
        AuPelaksanaanRepository $repository,
        AuLaporanAuditRepository $laporanRepository
    ) {
        $this->repository = $repository;
        $this->laporanRepository = $laporanRepository;
    }

    public function getAllPelaksanaan($kodelap)
    {
        return $this->repository->getAllByKodelap($kodelap);
    }

    public function getPelaksanaanById($kodepelaksanaan)
    {
        return $this->repository->findById($kodepelaksanaan);
    }

    public function createPelaksanaan($kodelap, $data)
    {
        // Validasi laporan exists
        $laporan = $this->laporanRepository->findById($kodelap);

        // Validasi periode aktif
        if (!$this->laporanRepository->isPeriodeActive($laporan->periodeaudit)) {
            throw new \Exception('Periode audit tidak aktif');
        }

        $data['kodelap'] = $kodelap;

        // Auto-generate urutan jika tidak ada
        if (empty($data['urutan'])) {
            $data['urutan'] = $this->repository->getNextUrutan($kodelap);
        }

        return $this->repository->create($data);
    }

    public function updatePelaksanaan($kodepelaksanaan, $data)
    {
        $pelaksanaan = $this->repository->findById($kodepelaksanaan);
        $laporan = $this->laporanRepository->findById($pelaksanaan->kodelap);

        // Validasi periode aktif
        if (!$this->laporanRepository->isPeriodeActive($laporan->periodeaudit)) {
            throw new \Exception('Periode audit tidak aktif');
        }

        return $this->repository->update($kodepelaksanaan, $data);
    }

    public function deletePelaksanaan($kodepelaksanaan)
    {
        $pelaksanaan = $this->repository->findById($kodepelaksanaan);
        $laporan = $this->laporanRepository->findById($pelaksanaan->kodelap);

        // Validasi periode aktif
        if (!$this->laporanRepository->isPeriodeActive($laporan->periodeaudit)) {
            throw new \Exception('Periode audit tidak aktif');
        }

        return $this->repository->delete($kodepelaksanaan);
    }
}
