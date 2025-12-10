<?php

namespace App\Repositories;

use App\Models\AuPelaksanaan;

class AuPelaksanaanRepository
{
    public function getAllByKodelap($kodelap)
    {
        return AuPelaksanaan::with('unit')
            ->where('kodelap', $kodelap)
            ->orderBy('urutan')
            ->get();
    }

    public function findById($kodepelaksanaan)
    {
        return AuPelaksanaan::with('unit')->findOrFail($kodepelaksanaan);
    }

    public function create($data)
    {
        return AuPelaksanaan::create($data);
    }

    public function update($kodepelaksanaan, $data)
    {
        $pelaksanaan = AuPelaksanaan::findOrFail($kodepelaksanaan);
        $pelaksanaan->update($data);
        return $pelaksanaan;
    }

    public function delete($kodepelaksanaan)
    {
        $pelaksanaan = AuPelaksanaan::findOrFail($kodepelaksanaan);
        return $pelaksanaan->delete();
    }

    public function getNextUrutan($kodelap)
    {
        $max = AuPelaksanaan::where('kodelap', $kodelap)->max('urutan');
        return ($max ?? 0) + 1;
    }
}
