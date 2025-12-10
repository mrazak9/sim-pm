<?php

namespace App\Repositories;

use App\Models\AuChecklist;

class AuChecklistRepository
{
    public function getAllByKodelap($kodelap)
    {
        return AuChecklist::where('kodelap', $kodelap)
            ->orderBy('nochecklist')
            ->get();
    }

    public function findById($nochecklist)
    {
        return AuChecklist::findOrFail($nochecklist);
    }

    public function create($data)
    {
        return AuChecklist::create($data);
    }

    public function update($nochecklist, $data)
    {
        $checklist = AuChecklist::findOrFail($nochecklist);
        $checklist->update($data);
        return $checklist;
    }

    public function delete($nochecklist)
    {
        $checklist = AuChecklist::findOrFail($nochecklist);
        return $checklist->delete();
    }
}
