<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AuJadwalAuditResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'kodejadwalaudit' => $this->kodejadwalaudit,
            'kodelap' => $this->kodelap,
            'tanggalmulai' => $this->tanggalmulai?->format('Y-m-d'),
            'tanggalselesai' => $this->tanggalselesai?->format('Y-m-d'),
            'waktuaudit' => $this->waktuaudit,
            'kegiatan' => $this->kegiatan,
            'pj' => $this->pj,
            'audit' => $this->audit,
            'tipeaudit' => $this->tipeaudit,
            'standaraudit' => $this->standaraudit,
            'lingkupaudit' => $this->lingkupaudit,

            't_username' => $this->t_username,
            't_updatetime' => $this->t_updatetime,
            't_ipaddress' => $this->t_ipaddress,
        ];
    }
}
