<?php

namespace App\Repositories;

use App\Models\AuJadwalAudit;

class AuJadwalAuditRepository
{
    public function getAllByKodelap($kodelap)
    {
        return AuJadwalAudit::where('kodelap', $kodelap)
            ->orderBy('tanggalmulai')
            ->get();
    }

    public function findById($kodejadwalaudit)
    {
        return AuJadwalAudit::findOrFail($kodejadwalaudit);
    }

    public function create($data)
    {
        return AuJadwalAudit::create($data);
    }

    public function update($kodejadwalaudit, $data)
    {
        $jadwal = AuJadwalAudit::findOrFail($kodejadwalaudit);
        $jadwal->update($data);
        return $jadwal;
    }

    public function delete($kodejadwalaudit)
    {
        $jadwal = AuJadwalAudit::findOrFail($kodejadwalaudit);
        return $jadwal->delete();
    }
}
