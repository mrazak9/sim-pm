<?php

namespace App\Repositories;

use App\Models\AuLaporanAudit;
use App\Models\PeriodeAudit;
use Illuminate\Support\Facades\DB;

class AuLaporanAuditRepository
{
    public function getAll($filters = [])
    {
        $query = AuLaporanAudit::with(['periodeAudit', 'unit']);

        if (!empty($filters['periodeaudit'])) {
            $query->where('periodeaudit', $filters['periodeaudit']);
        }

        if (!empty($filters['kodeunit'])) {
            $query->where('kodeunit', $filters['kodeunit']);
        }

        if (!empty($filters['isselesai'])) {
            $query->where('isselesai', $filters['isselesai']);
        }

        if (!empty($filters['search'])) {
            $query->where('kodelap', 'ILIKE', '%' . $filters['search'] . '%');
        }

        return $query->orderBy('kodelap', 'desc')->paginate($filters['per_page'] ?? 10);
    }

    public function findById($kodelap)
    {
        return AuLaporanAudit::with([
            'periodeAudit',
            'unit',
            'pelaksanaan.unit',
            'jadwalAudit',
            'checklist',
            'saranAudit',
            'temuanAudit.uraian',
            'temuanAudit.akarPenyebab',
            'temuanAudit.tindakanTemuan',
            'temuanAudit.tindakanPenyebab',
            'temuanAudit.saranPerbaikan',
            'temuanAudit.analisisPenyebab',
            'temuanAudit.akibat',
            'temuanAudit.tindakanKoreksi',
        ])->findOrFail($kodelap);
    }

    public function create($data)
    {
        return AuLaporanAudit::create($data);
    }

    public function update($kodelap, $data)
    {
        $laporan = AuLaporanAudit::findOrFail($kodelap);
        $laporan->update($data);
        return $laporan;
    }

    public function delete($kodelap)
    {
        $laporan = AuLaporanAudit::findOrFail($kodelap);
        return $laporan->delete();
    }

    public function exists($kodelap)
    {
        return AuLaporanAudit::where('kodelap', $kodelap)->exists();
    }

    public function findOrCreate($kodelap, $periodeaudit, $kodeunit)
    {
        return AuLaporanAudit::firstOrCreate(
            ['kodelap' => $kodelap],
            [
                'periodeaudit' => $periodeaudit,
                'kodeunit' => $kodeunit,
                'isselesai' => 'T',
            ]
        );
    }

    public function isPeriodeActive($periodeaudit)
    {
        return PeriodeAudit::where('periodeaudit', $periodeaudit)
            ->where('isaktif', 'Y')
            ->exists();
    }
}
