<?php

namespace App\Services;

use App\Repositories\AuJadwalAuditRepository;
use App\Repositories\AuLaporanAuditRepository;

class AuJadwalAuditService
{
    protected $repository;
    protected $laporanRepository;

    public function __construct(
        AuJadwalAuditRepository $repository,
        AuLaporanAuditRepository $laporanRepository
    ) {
        $this->repository = $repository;
        $this->laporanRepository = $laporanRepository;
    }

    public function getAllJadwal($kodelap)
    {
        return $this->repository->getAllByKodelap($kodelap);
    }

    public function getJadwalById($kodejadwalaudit)
    {
        return $this->repository->findById($kodejadwalaudit);
    }

    public function createJadwal($kodelap, $data)
    {
        $laporan = $this->laporanRepository->findById($kodelap);

        if (!$this->laporanRepository->isPeriodeActive($laporan->periodeaudit)) {
            throw new \Exception('Periode audit tidak aktif');
        }

        $data['kodelap'] = $kodelap;

        return $this->repository->create($data);
    }

    public function updateJadwal($kodejadwalaudit, $data)
    {
        $jadwal = $this->repository->findById($kodejadwalaudit);
        $laporan = $this->laporanRepository->findById($jadwal->kodelap);

        if (!$this->laporanRepository->isPeriodeActive($laporan->periodeaudit)) {
            throw new \Exception('Periode audit tidak aktif');
        }

        return $this->repository->update($kodejadwalaudit, $data);
    }

    public function deleteJadwal($kodejadwalaudit)
    {
        $jadwal = $this->repository->findById($kodejadwalaudit);
        $laporan = $this->laporanRepository->findById($jadwal->kodelap);

        if (!$this->laporanRepository->isPeriodeActive($laporan->periodeaudit)) {
            throw new \Exception('Periode audit tidak aktif');
        }

        return $this->repository->delete($kodejadwalaudit);
    }
}
