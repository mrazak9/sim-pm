<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AuChecklistAuditResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'nochecklist' => $this->nochecklist,
            'kodelap' => $this->kodelap,
            'klausul' => $this->klausul,
            'pertanyaan' => $this->pertanyaan,
            'jawaban' => $this->jawaban,
            'keterangan' => $this->keterangan,
            't_username' => $this->t_username,
            't_updatetime' => $this->t_updatetime,
            't_ipaddress' => $this->t_ipaddress,
        ];
    }
}
