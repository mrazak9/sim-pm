<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuPenugasanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'periodeaudit' => $this->periodeaudit,
            'nosk' => $this->nosk,
            'perihal' => $this->perihal,
            'tglsktgs' => $this->tglsktgs?->format('Y-m-d'),
            'pemberitugas' => $this->pemberitugas,
            'temaaudit' => $this->temaaudit,
            'lingkup' => $this->lingkup,
            'tglawalrapat' => $this->tglawalrapat?->format('Y-m-d'),
            'tglakhirrapat' => $this->tglakhirrapat?->format('Y-m-d'),
            'filesk' => $this->filesk,
            'filesk_url' => $this->filesk ? asset($this->filesk) : null,
            'namapemberitugas' => $this->namapemberitugas,
            'jadwalaudit' => $this->jadwalaudit,
            'periode_audit' => $this->whenLoaded('periodeAudit', function () {
                return [
                    'periodeaudit' => $this->periodeAudit->periodeaudit,
                    'keterangan' => $this->periodeAudit->keterangan ?? null,
                ];
            }),
            't_username' => $this->t_username,
            't_updatetime' => $this->t_updatetime,
        ];
    }
}
