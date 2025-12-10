<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AuPelaksanaanResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'kodepelaksanaan' => $this->kodepelaksanaan,
            'kodelap' => $this->kodelap,
            'urutan' => $this->urutan,
            'uraian' => $this->uraian,
            'kodeunit' => $this->kodeunit,

            'unit' => $this->whenLoaded('unit', function () {
                return [
                    'kodeunit' => $this->unit->kodeunit,
                    'namaunit' => $this->unit->namaunit,
                ];
            }),

            't_username' => $this->t_username,
            't_updatetime' => $this->t_updatetime,
            't_ipaddress' => $this->t_ipaddress,
        ];
    }
}
