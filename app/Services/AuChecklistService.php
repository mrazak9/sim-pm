<?php

namespace App\Services;

use App\Repositories\AuChecklistRepository;
use App\Repositories\AuLaporanAuditRepository;

class AuChecklistService
{
    protected $repository;
    protected $laporanRepository;

    public function __construct(
        AuChecklistRepository $repository,
        AuLaporanAuditRepository $laporanRepository
    ) {
        $this->repository = $repository;
        $this->laporanRepository = $laporanRepository;
    }

    public function getAllChecklist($kodelap)
    {
        return $this->repository->getAllByKodelap($kodelap);
    }

    public function getChecklistById($nochecklist)
    {
        return $this->repository->findById($nochecklist);
    }

    public function createChecklist($kodelap, $data)
    {
        $laporan = $this->laporanRepository->findById($kodelap);

        if (!$this->laporanRepository->isPeriodeActive($laporan->periodeaudit)) {
            throw new \Exception('Periode audit tidak aktif');
        }

        $data['kodelap'] = $kodelap;

        return $this->repository->create($data);
    }

    public function updateChecklist($nochecklist, $data)
    {
        $checklist = $this->repository->findById($nochecklist);
        $laporan = $this->laporanRepository->findById($checklist->kodelap);

        if (!$this->laporanRepository->isPeriodeActive($laporan->periodeaudit)) {
            throw new \Exception('Periode audit tidak aktif');
        }

        return $this->repository->update($nochecklist, $data);
    }

    public function deleteChecklist($nochecklist)
    {
        $checklist = $this->repository->findById($nochecklist);
        $laporan = $this->laporanRepository->findById($checklist->kodelap);

        if (!$this->laporanRepository->isPeriodeActive($laporan->periodeaudit)) {
            throw new \Exception('Periode audit tidak aktif');
        }

        return $this->repository->delete($nochecklist);
    }
}
