<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AuSaranAuditResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'kodesaranaudit' => $this->kodesaranaudit,
            'kodelap' => $this->kodelap,
            'skor' => $this->skor,
            'predikat' => $this->predikat,
            'temuan' => $this->temuan,
            'saran' => $this->saran,

            't_username' => $this->t_username,
            't_updatetime' => $this->t_updatetime,
            't_ipaddress' => $this->t_ipaddress,
        ];
    }
}
