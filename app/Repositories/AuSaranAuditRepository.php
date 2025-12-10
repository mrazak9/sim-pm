<?php

namespace App\Repositories;

use App\Models\AuSaranAudit;

class AuSaranAuditRepository
{
    public function getAllByKodelap($kodelap)
    {
        return AuSaranAudit::where('kodelap', $kodelap)
            ->orderBy('kodesaranaudit')
            ->get();
    }

    public function findById($kodesaranaudit)
    {
        return AuSaranAudit::findOrFail($kodesaranaudit);
    }

    public function create($data)
    {
        return AuSaranAudit::create($data);
    }

    public function update($kodesaranaudit, $data)
    {
        $saran = AuSaranAudit::findOrFail($kodesaranaudit);
        $saran->update($data);
        return $saran;
    }

    public function delete($kodesaranaudit)
    {
        $saran = AuSaranAudit::findOrFail($kodesaranaudit);
        return $saran->delete();
    }
}
