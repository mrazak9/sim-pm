<?php

namespace App\Services;

use App\Repositories\AuPenugasanIsoRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuPenugasanIsoService
{
    protected $repository;

    public function __construct(AuPenugasanIsoRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAllPenugasan($filters = [])
    {
        return $this->repository->getAll($filters);
    }

    public function getPenugasanById($id)
    {
        return $this->repository->findById($id);
    }

    public function createPenugasan(array $data)
    {
        $data = $this->addAuditFields($data);
        return $this->repository->create($data);
    }

    public function updatePenugasan($id, array $data)
    {
        $data = $this->addAuditFields($data);
        return $this->repository->update($id, $data);
    }

    public function deletePenugasan($id)
    {
        return $this->repository->delete($id);
    }

    protected function addAuditFields(array $data)
    {
        $user = Auth::user();
        $data['t_username'] = $user->username ?? 'system';
        $data['t_ipaddress'] = request()->ip();
        $data['t_updatetime'] = now()->format('Y-m-d H:i:s');

        return $data;
    }
}
