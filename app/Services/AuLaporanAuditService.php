<?php

namespace App\Services;

use App\Repositories\AuLaporanAuditRepository;
use Illuminate\Support\Facades\DB;

class AuLaporanAuditService
{
    protected $repository;

    public function __construct(AuLaporanAuditRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAllLaporan($filters)
    {
        return $this->repository->getAll($filters);
    }

    public function getLaporanById($kodelap)
    {
        return $this->repository->findById($kodelap);
    }

    public function createLaporan($data)
    {
        // Generate kodelap
        $kodelap = $this->generateKodelap($data['periodeaudit'], $data['kodeunit']);

        // Validasi periode aktif
        if (!$this->repository->isPeriodeActive($data['periodeaudit'])) {
            throw new \Exception('Periode audit tidak aktif');
        }

        $data['kodelap'] = $kodelap;
        $data['isselesai'] = $data['isselesai'] ?? 'T';

        return $this->repository->create($data);
    }

    public function updateLaporan($kodelap, $data)
    {
        $laporan = $this->repository->findById($kodelap);

        // Validasi periode aktif
        if (!$this->repository->isPeriodeActive($laporan->periodeaudit)) {
            throw new \Exception('Periode audit tidak aktif');
        }

        return $this->repository->update($kodelap, $data);
    }

    public function deleteLaporan($kodelap)
    {
        $laporan = $this->repository->findById($kodelap);

        // Validasi periode aktif
        if (!$this->repository->isPeriodeActive($laporan->periodeaudit)) {
            throw new \Exception('Periode audit tidak aktif');
        }

        return $this->repository->delete($kodelap);
    }

    public function generateKodelap($periodeaudit, $kodeunit)
    {
        return $periodeaudit . '-' . $kodeunit;
    }

    public function ensureLaporanExists($periodeaudit, $kodeunit)
    {
        $kodelap = $this->generateKodelap($periodeaudit, $kodeunit);

        // Validasi periode aktif
        if (!$this->repository->isPeriodeActive($periodeaudit)) {
            throw new \Exception('Periode audit tidak aktif');
        }

        return $this->repository->findOrCreate($kodelap, $periodeaudit, $kodeunit);
    }
}
