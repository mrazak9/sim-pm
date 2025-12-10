<?php

namespace App\Repositories;

use App\Models\AuPenugasanIso;
use Illuminate\Support\Facades\DB;

class AuPenugasanIsoRepository
{
    public function getAll($filters = [])
    {
        $query = AuPenugasanIso::with(['periodeAuditIso']);

        if (!empty($filters['periodeauditiso'])) {
            $query->where('periodeauditiso', $filters['periodeauditiso']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nosk', 'ilike', "%{$search}%")
                    ->orWhere('perihal', 'ilike', "%{$search}%")
                    ->orWhere('temaaudit', 'ilike', "%{$search}%");
            });
        }

        return $query->orderBy('tglsktgs', 'desc')->get();
    }

    public function findById($id)
    {
        return AuPenugasanIso::with(['periodeAuditIso'])->find($id);
    }

    public function create(array $data)
    {
        return AuPenugasanIso::create($data);
    }

    public function update($id, array $data)
    {
        $penugasan = AuPenugasanIso::findOrFail($id);
        $penugasan->update($data);
        return $penugasan->fresh(['periodeAuditIso']);
    }

    public function delete($id)
    {
        $penugasan = AuPenugasanIso::findOrFail($id);
        return $penugasan->delete();
    }

    public function exists($periodeauditiso)
    {
        return AuPenugasanIso::where('periodeauditiso', $periodeauditiso)->exists();
    }
}
