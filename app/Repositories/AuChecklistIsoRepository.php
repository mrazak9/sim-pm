<?php

namespace App\Repositories;

use App\Models\AuChecklistIso;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class AuChecklistIsoRepository
{
    protected AuChecklistIso $model;

    public function __construct(AuChecklistIso $model)
    {
        $this->model = $model;
    }

    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->query();

        if (isset($filters['is_aktif'])) {
            $isAktif = $filters['is_aktif'] === 'Y' || $filters['is_aktif'] === true || $filters['is_aktif'] === '1';
            $query->where('isaktif', $isAktif ? 'Y' : 'T');
        }

        if (isset($filters['klausul']) && $filters['klausul'] !== '') {
            $query->where('klausul', 'ILIKE', "%{$filters['klausul']}%");
        }

        if (isset($filters['search']) && $filters['search'] !== '') {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('standar', 'ILIKE', "%{$search}%")
                    ->orWhere('nochecklistiso', 'ILIKE', "%{$search}%")
                    ->orWhere('klausul', 'ILIKE', "%{$search}%")
                    ->orWhere('referensi', 'ILIKE', "%{$search}%")
                    ->orWhere('dokumen', 'ILIKE', "%{$search}%");
            });
        }

        return $query->orderBy('nochecklistiso')->paginate($perPage);
    }

    public function findById($id): ?AuChecklistIso
    {
        return $this->model->where('nochecklistiso', $id)->first();
    }

    public function create(array $data): AuChecklistIso
    {
        $record = new AuChecklistIso();
        $record->nochecklistiso = $data['kode'];
        $record->standar = $data['pertanyaan'] ?? $data['standar'] ?? null;
        $record->klausul = $data['klausul'] ?? null;
        $record->referensi = $data['referensi'] ?? null;
        $record->dokumen = $data['bukti'] ?? $data['dokumen'] ?? null;
        $record->isaktif = ($data['is_aktif'] ?? true) ? 'Y' : 'T';
        $record->t_username = auth()->user()->username ?? 'system';
        $record->t_ipaddress = request()->ip();
        $record->t_updatetime = now();
        $record->save();

        return $record;
    }

    public function update(AuChecklistIso $checklist, array $data): AuChecklistIso
    {
        if (isset($data['pertanyaan'])) {
            $checklist->standar = $data['pertanyaan'];
        }
        if (isset($data['standar'])) {
            $checklist->standar = $data['standar'];
        }
        if (isset($data['klausul'])) {
            $checklist->klausul = $data['klausul'];
        }
        if (isset($data['referensi'])) {
            $checklist->referensi = $data['referensi'];
        }
        if (isset($data['bukti'])) {
            $checklist->dokumen = $data['bukti'];
        }
        if (isset($data['dokumen'])) {
            $checklist->dokumen = $data['dokumen'];
        }
        if (isset($data['is_aktif'])) {
            $checklist->isaktif = $data['is_aktif'] ? 'Y' : 'T';
        }
        $checklist->t_username = auth()->user()->username ?? 'system';
        $checklist->t_ipaddress = request()->ip();
        $checklist->t_updatetime = now();
        $checklist->save();

        return $checklist->fresh();
    }

    public function delete(AuChecklistIso $checklist): bool
    {
        return $checklist->delete();
    }

    public function kodeExists(string $kode, $exceptId = null): bool
    {
        $query = $this->model->where('nochecklistiso', $kode);
        if ($exceptId) {
            $query->where('nochecklistiso', '!=', $exceptId);
        }
        return $query->exists();
    }

    public function getActive(): Collection
    {
        return $this->model->where('isaktif', 'Y')
            ->orderBy('nochecklistiso')
            ->get();
    }

    public function getByKlausul(string $klausul): Collection
    {
        return $this->model->where('klausul', $klausul)
            ->where('isaktif', 'Y')
            ->orderBy('nochecklistiso')
            ->get();
    }

    public function getStatistics(): array
    {
        return [
            'total' => $this->model->count(),
            'active' => $this->model->where('isaktif', 'Y')->count(),
            'inactive' => $this->model->where('isaktif', 'T')->count(),
        ];
    }
}
