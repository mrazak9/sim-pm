<?php

namespace App\Http\Resources\Referensi;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuChecklistIsoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kodelapiso' => $this->kodelapiso,
            'nochecklistiso' => $this->nochecklistiso,
            'pertanyaan' => $this->standar,
            'bukti' => $this->dokumen,
            'nilai' => $this->nilai,
        ];
    }
}
