<?php

namespace App\Services;

use App\Models\TahunAkademik;
use App\Repositories\TahunAkademikRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TahunAkademikService
{
    protected TahunAkademikRepository $repository;

    public function __construct(TahunAkademikRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get all tahun akademik with filters and pagination
     */
    public function getAllTahunAkademik(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->getAll($filters, $perPage);
    }

    /**
     * Get tahun akademik by ID
     */
    public function getTahunAkademikById(string $id): ?TahunAkademik
    {
        return $this->repository->findById($id);
    }

    /**
     * Create new tahun akademik
     */
    public function createTahunAkademik(array $data): TahunAkademik
    {
        try {
            // Check if kode already exists
            $kode = $data['kode_tahun'] ?? $data['idperiode'] ?? null;
            if ($kode && $this->repository->kodeExists($kode)) {
                throw new \Exception('Kode Tahun Akademik sudah digunakan');
            }

            $tahunAkademik = $this->repository->create($data);

            Log::info('Tahun Akademik created successfully', ['idperiode' => $tahunAkademik->idperiode]);

            return $tahunAkademik;
        } catch (\Exception $e) {
            Log::error('Failed to create Tahun Akademik', [
                'error' => $e->getMessage(),
                'data' => $data
            ]);
            throw $e;
        }
    }

    /**
     * Update tahun akademik
     */
    public function updateTahunAkademik(string $id, array $data): TahunAkademik
    {
        try {
            $tahunAkademik = $this->repository->findById($id);

            if (!$tahunAkademik) {
                throw new \Exception('Tahun Akademik tidak ditemukan');
            }

            $tahunAkademik = $this->repository->update($tahunAkademik, $data);

            Log::info('Tahun Akademik updated successfully', ['idperiode' => $id]);

            return $tahunAkademik;
        } catch (\Exception $e) {
            Log::error('Failed to update Tahun Akademik', [
                'error' => $e->getMessage(),
                'idperiode' => $id
            ]);
            throw $e;
        }
    }

    /**
     * Delete tahun akademik
     */
    public function deleteTahunAkademik(string $id): void
    {
        try {
            $tahunAkademik = $this->repository->findById($id);

            if (!$tahunAkademik) {
                throw new \Exception('Tahun Akademik tidak ditemukan');
            }

            $this->repository->delete($tahunAkademik);

            Log::info('Tahun Akademik deleted successfully', ['idperiode' => $id]);
        } catch (\Exception $e) {
            Log::error('Failed to delete Tahun Akademik', [
                'error' => $e->getMessage(),
                'idperiode' => $id
            ]);
            throw $e;
        }
    }

    /**
     * Get active tahun akademik (all for legacy)
     */
    public function getActiveTahunAkademik(): Collection
    {
        return $this->repository->getActive();
    }

    /**
     * Get current tahun akademik
     */
    public function getCurrentTahunAkademik(): ?TahunAkademik
    {
        return $this->repository->getCurrent();
    }

    /**
     * Get upcoming tahun akademik
     */
    public function getUpcomingTahunAkademik(): ?TahunAkademik
    {
        return $this->repository->getUpcoming();
    }

    /**
     * Get tahun akademik by semester
     */
    public function getTahunAkademikBySemester(string $semester): Collection
    {
        return $this->repository->getBySemester($semester);
    }

    /**
     * Get statistics
     */
    public function getStatistics(): array
    {
        return $this->repository->getStatistics();
    }

    /**
     * Toggle active status - Not supported in legacy (no is_active field)
     */
    public function toggleActiveStatus(string $id): TahunAkademik
    {
        $tahunAkademik = $this->repository->findById($id);

        if (!$tahunAkademik) {
            throw new \Exception('Tahun Akademik tidak ditemukan');
        }

        // Legacy tidak punya is_active, return as-is
        Log::info('Toggle active not supported for legacy', ['idperiode' => $id]);

        return $tahunAkademik;
    }

    /**
     * Get distinct years for filter dropdown
     */
    public function getDistinctYears(): array
    {
        return $this->repository->getDistinctYears();
    }
}
