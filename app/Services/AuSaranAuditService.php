<?php

namespace App\Services;

use App\Repositories\AuSaranAuditRepository;
use App\Repositories\AuLaporanAuditRepository;

class AuSaranAuditService
{
    protected $repository;
    protected $laporanRepository;

    public function __construct(
        AuSaranAuditRepository $repository,
        AuLaporanAuditRepository $laporanRepository
    ) {
        $this->repository = $repository;
        $this->laporanRepository = $laporanRepository;
    }

    public function getAllSaran($kodelap)
    {
        return $this->repository->getAllByKodelap($kodelap);
    }

    public function getSaranById($kodesaranaudit)
    {
        return $this->repository->findById($kodesaranaudit);
    }

    public function createSaran($kodelap, $data)
    {
        $laporan = $this->laporanRepository->findById($kodelap);

        if (!$this->laporanRepository->isPeriodeActive($laporan->periodeaudit)) {
            throw new \Exception('Periode audit tidak aktif');
        }

        $data['kodelap'] = $kodelap;

        return $this->repository->create($data);
    }

    public function updateSaran($kodesaranaudit, $data)
    {
        $saran = $this->repository->findById($kodesaranaudit);
        $laporan = $this->laporanRepository->findById($saran->kodelap);

        if (!$this->laporanRepository->isPeriodeActive($laporan->periodeaudit)) {
            throw new \Exception('Periode audit tidak aktif');
        }

        return $this->repository->update($kodesaranaudit, $data);
    }

    public function deleteSaran($kodesaranaudit)
    {
        $saran = $this->repository->findById($kodesaranaudit);
        $laporan = $this->laporanRepository->findById($saran->kodelap);

        if (!$this->laporanRepository->isPeriodeActive($laporan->periodeaudit)) {
            throw new \Exception('Periode audit tidak aktif');
        }

        return $this->repository->delete($kodesaranaudit);
    }
}
