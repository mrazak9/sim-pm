<?php

namespace App\Repositories;

use App\Models\AuPenugasan;
use Illuminate\Support\Facades\DB;

class AuPenugasanRepository
{
    protected $model;

    public function __construct(AuPenugasan $model)
    {
        $this->model = $model;
    }

    public function getAllPaginated($perPage = 10, $search = null, $periodeaudit = null)
    {
        $query = $this->model->with('periodeAudit')
            ->orderBy('tglsktgs', 'desc');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nosk', 'ilike', "%{$search}%")
                    ->orWhere('perihal', 'ilike', "%{$search}%")
                    ->orWhere('temaaudit', 'ilike', "%{$search}%")
                    ->orWhere('namapemberitugas', 'ilike', "%{$search}%");
            });
        }

        if ($periodeaudit) {
            $query->where('periodeaudit', $periodeaudit);
        }

        return $query->paginate($perPage);
    }

    public function findById($id)
    {
        return $this->model->with('periodeAudit')->find($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $penugasan = $this->findById($id);
        if ($penugasan) {
            $penugasan->update($data);
            return $penugasan->fresh();
        }
        return null;
    }

    public function delete($id)
    {
        $penugasan = $this->findById($id);
        if ($penugasan) {
            return $penugasan->delete();
        }
        return false;
    }

    public function getByPeriode($periodeaudit)
    {
        return $this->model->where('periodeaudit', $periodeaudit)->first();
    }
}
