<?php

namespace App\Repositories;

use App\Models\ProgramStudi;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ProgramStudiRepository
{
    protected ProgramStudi $model;

    public function __construct(ProgramStudi $model)
    {
        $this->model = $model;
    }

    /**
     * Get all program studi with filters and pagination
     */
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->with(['unitKerja']);

        // Filter is_active menggunakan field legacy 'statusbuka'
        if (isset($filters['is_active'])) {
            $query->where('statusbuka', $filters['is_active'] ? 'Y' : 'N');
        }

        // Filter jenjang menggunakan field legacy 'kode_jenjang_studi'
        if (isset($filters['jenjang'])) {
            $query->where('kode_jenjang_studi', $filters['jenjang']);
        }

        // Filter unit_kerja_id menggunakan field legacy 'kodeunit'
        if (isset($filters['unit_kerja_id'])) {
            $query->where('kodeunit', $filters['unit_kerja_id']);
        }

        // Filter akreditasi menggunakan field legacy 'statusakreditasi'
        if (isset($filters['akreditasi'])) {
            $query->where('statusakreditasi', 'LIKE', "%{$filters['akreditasi']}%");
        }

        // Search menggunakan field legacy
        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nama_program_studi', 'LIKE', "%{$search}%")
                    ->orWhere('epskodeprodi', 'LIKE', "%{$search}%")
                    ->orWhere('gelar', 'LIKE', "%{$search}%");
            });
        }

        // Order by menggunakan field legacy 'nama_program_studi'
        return $query->orderBy('nama_program_studi')->paginate($perPage);
    }

    /**
     * Find program studi by ID (epskodeprodi adalah PK)
     */
    public function findById(string $id, array $with = []): ?ProgramStudi
    {
        $query = $this->model->query();

        if (!empty($with)) {
            $query->with($with);
        }

        // Cari berdasarkan epskodeprodi (PK)
        return $query->where('epskodeprodi', $id)->first();
    }

    /**
     * Create new program studi
     */
    public function create(array $data): ProgramStudi
    {
        return $this->model->create($data);
    }

    /**
     * Update program studi
     */
    public function update(ProgramStudi $programStudi, array $data): ProgramStudi
    {
        $programStudi->update($data);
        return $programStudi->fresh(['unitKerja']);
    }

    /**
     * Delete program studi
     */
    public function delete(ProgramStudi $programStudi): bool
    {
        return $programStudi->delete();
    }

    /**
     * Check if kode_prodi already exists (menggunakan epskodeprodi)
     */
    public function kodeExists(string $kode, ?string $exceptId = null): bool
    {
        $query = $this->model->where('epskodeprodi', $kode);

        if ($exceptId) {
            $query->where('epskodeprodi', '!=', $exceptId);
        }

        return $query->exists();
    }

    /**
     * Get all active program studi (menggunakan statusbuka)
     */
    public function getActive(): Collection
    {
        return $this->model->where('statusbuka', 'Y')
            ->with('unitKerja')
            ->orderBy('nama_program_studi')
            ->get();
    }

    /**
     * Get program studi by jenjang (menggunakan kode_jenjang_studi)
     */
    public function getByJenjang(string $jenjang): Collection
    {
        return $this->model->where('kode_jenjang_studi', $jenjang)
            ->where('statusbuka', 'Y')
            ->with('unitKerja')
            ->orderBy('nama_program_studi')
            ->get();
    }

    /**
     * Get program studi by unit kerja (menggunakan kodeunit)
     */
    public function getByUnitKerja(string $unitKerjaId): Collection
    {
        return $this->model->where('kodeunit', $unitKerjaId)
            ->where('statusbuka', 'Y')
            ->orderBy('nama_program_studi')
            ->get();
    }

    /**
     * Get program studi by akreditasi (menggunakan statusakreditasi)
     */
    public function getByAkreditasi(string $akreditasi): Collection
    {
        return $this->model->where('statusakreditasi', $akreditasi)
            ->where('statusbuka', 'Y')
            ->with('unitKerja')
            ->orderBy('nama_program_studi')
            ->get();
    }

    /**
     * Get statistics - menggunakan field legacy
     */
    public function getStatistics(): array
    {
        return [
            'total' => $this->model->count(),
            'active' => $this->model->where('statusbuka', 'Y')->count(),
            'inactive' => $this->model->where('statusbuka', 'N')->count(),
            'by_jenjang' => $this->model->selectRaw('kode_jenjang_studi, COUNT(*) as count')
                ->groupBy('kode_jenjang_studi')
                ->pluck('count', 'kode_jenjang_studi')
                ->toArray(),
            'by_akreditasi' => $this->model->selectRaw('kode_akreditasi, COUNT(*) as count')
                ->whereNotNull('kode_akreditasi')
                ->groupBy('kode_akreditasi')
                ->pluck('count', 'kode_akreditasi')
                ->toArray(),
        ];
    }
}
