<?php

namespace App\Services;

use App\Models\AuChecklistIso;
use App\Repositories\AuChecklistIsoRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AuChecklistIsoService
{
    protected AuChecklistIsoRepository $repository;

    public function __construct(AuChecklistIsoRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->getAll($filters, $perPage);
    }

    public function getById($id): ?AuChecklistIso
    {
        return $this->repository->findById($id);
    }

    public function create(array $data): AuChecklistIso
    {
        DB::connection('simmutu')->beginTransaction();
        try {
            if ($this->repository->kodeExists($data['kode'])) {
                throw new \Exception('Kode Checklist ISO sudah digunakan');
            }

            $checklist = $this->repository->create($data);

            DB::connection('simmutu')->commit();
            Log::info('AuChecklistIso created successfully', ['id' => $checklist->nochecklistiso]);

            return $checklist;
        } catch (\Exception $e) {
            DB::connection('simmutu')->rollBack();
            Log::error('Failed to create AuChecklistIso', ['error' => $e->getMessage(), 'data' => $data]);
            throw $e;
        }
    }

    public function update($id, array $data): AuChecklistIso
    {
        DB::connection('simmutu')->beginTransaction();
        try {
            $checklist = $this->repository->findById($id);

            if (!$checklist) {
                throw new \Exception('Checklist ISO tidak ditemukan');
            }

            if (isset($data['kode']) && $data['kode'] !== $id && $this->repository->kodeExists($data['kode'], $id)) {
                throw new \Exception('Kode Checklist ISO sudah digunakan');
            }

            $checklist = $this->repository->update($checklist, $data);

            DB::connection('simmutu')->commit();
            Log::info('AuChecklistIso updated successfully', ['id' => $id]);

            return $checklist;
        } catch (\Exception $e) {
            DB::connection('simmutu')->rollBack();
            Log::error('Failed to update AuChecklistIso', ['error' => $e->getMessage(), 'id' => $id]);
            throw $e;
        }
    }

    public function delete($id): void
    {
        DB::connection('simmutu')->beginTransaction();
        try {
            $checklist = $this->repository->findById($id);

            if (!$checklist) {
                throw new \Exception('Checklist ISO tidak ditemukan');
            }

            $this->repository->delete($checklist);

            DB::connection('simmutu')->commit();
            Log::info('AuChecklistIso deleted successfully', ['id' => $id]);
        } catch (\Exception $e) {
            DB::connection('simmutu')->rollBack();
            Log::error('Failed to delete AuChecklistIso', ['error' => $e->getMessage(), 'id' => $id]);
            throw $e;
        }
    }

    public function getActive(): Collection
    {
        return $this->repository->getActive();
    }

    public function getByKlausul(string $klausul): Collection
    {
        return $this->repository->getByKlausul($klausul);
    }

    public function getStatistics(): array
    {
        return $this->repository->getStatistics();
    }

    public function toggleActive($id): AuChecklistIso
    {
        DB::connection('simmutu')->beginTransaction();
        try {
            $checklist = $this->repository->findById($id);

            if (!$checklist) {
                throw new \Exception('Checklist ISO tidak ditemukan');
            }

            $checklist = $this->repository->update($checklist, [
                'is_aktif' => !$checklist->is_aktif
            ]);

            DB::connection('simmutu')->commit();
            Log::info('AuChecklistIso status toggled', ['id' => $id, 'new_status' => $checklist->is_aktif]);

            return $checklist;
        } catch (\Exception $e) {
            DB::connection('simmutu')->rollBack();
            Log::error('Failed to toggle AuChecklistIso status', ['error' => $e->getMessage(), 'id' => $id]);
            throw $e;
        }
    }
}

