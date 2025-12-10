<?php

namespace App\Repositories;

use App\Models\AuTemuanAudit;

class AuTemuanAuditRepository
{
    protected $relations = [
        'uraian',
        'akarPenyebab',
        'analisisPenyebab',
        'akibat',
        'saranPerbaikan',
        'tindakanKoreksi'
    ];

    public function getAllByKodelap($kodelap)
    {
        return AuTemuanAudit::with($this->relations)
            ->where('kodelap', $kodelap)
            ->orderBy('notemuan')
            ->get();
    }

    public function findById($notemuan)
    {
        return AuTemuanAudit::with($this->relations)
            ->findOrFail($notemuan);
    }

    public function create($data)
    {
        // Generate notemuan if not provided
        if (empty($data['notemuan'])) {
            $data['notemuan'] = $this->generateNotemuan($data['kodelap']);
        }
        return AuTemuanAudit::create($data);
    }

    protected function generateNotemuan($kodelap)
    {
        // Format: TAXXXXXX (8 chars, e.g., TA101706)
        // Get the last temuan number globally
        $lastTemuan = AuTemuanAudit::where('notemuan', 'like', 'TA%')
            ->orderByRaw("notemuan DESC")
            ->first();

        if ($lastTemuan && preg_match('/TA(\d+)$/', $lastTemuan->notemuan, $matches)) {
            $nextNumber = (int) $matches[1] + 1;
        } else {
            $nextNumber = 100001;
        }

        // Format: TAXXXXXX (max 8 chars)
        return 'TA' . $nextNumber;
    }

    public function update($notemuan, $data)
    {
        $temuan = AuTemuanAudit::findOrFail($notemuan);
        $temuan->update($data);
        return $temuan;
    }

    public function delete($notemuan)
    {
        $temuan = AuTemuanAudit::findOrFail($notemuan);

        // Delete related records (cascade should handle this, but explicit for safety)
        $temuan->uraian()->delete();
        $temuan->akarPenyebab()->delete();
        $temuan->analisisPenyebab()->delete();
        $temuan->akibat()->delete();
        $temuan->saranPerbaikan()->delete();
        $temuan->tindakanKoreksi()->delete();

        return $temuan->delete();
    }
}
