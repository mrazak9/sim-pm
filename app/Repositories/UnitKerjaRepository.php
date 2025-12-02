<?php

namespace App\Repositories;

use App\Models\UnitKerja;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class UnitKerjaRepository
{
    protected UnitKerja $model;

    public function __construct(UnitKerja $model)
    {
        $this->model = $model;
    }

    /**
     * Get all unit kerja with filters and pagination
     */
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->with(['parent', 'children']);

        // Filter is_active - SKIP karena tidak ada field status aktif di legacy
        // Semua data dianggap aktif

        // Filter jenis_unit - SKIP karena tidak ada field jenis di legacy
        // Frontend bisa filter berdasarkan level jika perlu

        // Filter parent_id menggunakan field legacy 'kodeunitparent'
        if (isset($filters['parent_id'])) {
            $query->where('kodeunitparent', $filters['parent_id']);
        }

        // Search menggunakan field legacy
        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('namaunit', 'LIKE', "%{$search}%")
                    ->orWhere('kodeunit', 'LIKE', "%{$search}%")
                    ->orWhere('namasingkat', 'LIKE', "%{$search}%");
            });
        }

        // Order by menggunakan field legacy 'namaunit'
        return $query->orderBy('namaunit')->paginate($perPage);
    }

    /**
     * Find unit kerja by ID (kodeunit adalah PK)
     */
    public function findById(string $id, array $with = []): ?UnitKerja
    {
        $query = $this->model->query();

        if (!empty($with)) {
            $query->with($with);
        }

        // Cari berdasarkan kodeunit (PK)
        return $query->where('kodeunit', $id)->first();
    }

    /**
     * Create new unit kerja
     */
    public function create(array $data): UnitKerja
    {
        return $this->model->create($data);
    }

    /**
     * Update unit kerja
     */
    public function update(UnitKerja $unitKerja, array $data): UnitKerja
    {
        $unitKerja->update($data);
        return $unitKerja->fresh(['parent', 'children']);
    }

    /**
     * Delete unit kerja
     */
    public function delete(UnitKerja $unitKerja): bool
    {
        return $unitKerja->delete();
    }

    /**
     * Check if kode_unit already exists (menggunakan kodeunit sebagai PK)
     */
    public function kodeExists(string $kode, ?string $exceptId = null): bool
    {
        $query = $this->model->where('kodeunit', $kode);

        if ($exceptId) {
            $query->where('kodeunit', '!=', $exceptId);
        }

        return $query->exists();
    }

    /**
     * Get all active unit kerja
     * Semua data dianggap aktif karena tidak ada field status di legacy
     */
    public function getActive(): Collection
    {
        return $this->model->orderBy('namaunit')->get();
    }

    /**
     * Get unit kerja by jenis
     * Filter berdasarkan level karena tidak ada field jenis di legacy
     */
    public function getByJenis(string $jenis): Collection
    {
        $query = $this->model->newQuery();

        // Filter berdasarkan level
        if ($jenis === 'universitas') {
            $query->where('level', 0);
        } elseif ($jenis === 'fakultas') {
            $query->where('level', 1);
        }
        // Tambahkan filter lain jika perlu berdasarkan level

        return $query->orderBy('namaunit')->get();
    }

    /**
     * Get root units (no parent) - menggunakan kodeunitparent
     */
    public function getRootUnits(): Collection
    {
        return $this->model->where(function ($q) {
            $q->whereNull('kodeunitparent')
                ->orWhere('kodeunitparent', '');
        })
            ->with('children')
            ->orderBy('namaunit')
            ->get();
    }

    /**
     * Get children of a unit - menggunakan kodeunitparent
     */
    public function getChildren(string $parentId): Collection
    {
        return $this->model->where('kodeunitparent', $parentId)
            ->orderBy('namaunit')
            ->get();
    }

    /**
     * Check if unit has children - menggunakan kodeunitparent
     */
    public function hasChildren(string $id): bool
    {
        return $this->model->where('kodeunitparent', $id)->exists();
    }

    /**
     * Get statistics - menggunakan field legacy
     */
    public function getStatistics(): array
    {
        return [
            'total' => $this->model->count(),
            'active' => $this->model->count(), // Semua dianggap aktif
            'inactive' => 0, // Tidak ada inactive
            'by_level' => $this->model->selectRaw('level, COUNT(*) as count')
                ->groupBy('level')
                ->pluck('count', 'level')
                ->toArray(),
        ];
    }
}
