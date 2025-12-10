<?php

namespace App\Http\Resources\Referensi;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuChecklistResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'no' => $this->nochecklist,
            'pertanyaan' => $this->standar,
            'bukti' => $this->dokumen,
            'referensi' => $this->referensi,
        ];
    }
}
