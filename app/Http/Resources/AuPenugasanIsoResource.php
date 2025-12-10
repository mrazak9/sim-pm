<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AuPenugasanIsoResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'periodeauditiso' => $this->periodeauditiso,
            'nosk' => $this->nosk,
            'perihal' => $this->perihal,
            'tglsktgs' => $this->tglsktgs?->format('Y-m-d'),
            'pemberitugas' => $this->pemberitugas,
            'namapemberitugas' => $this->namapemberitugas,
            'temaaudit' => $this->temaaudit,
            'lingkup' => $this->lingkup,
            'tglawalrapat' => $this->tglawalrapat?->format('Y-m-d'),
            'tglakhirrapat' => $this->tglakhirrapat?->format('Y-m-d'),
            'fileskiso' => $this->fileskiso,
            't_username' => $this->t_username,
            't_ipaddress' => $this->t_ipaddress,
            't_updatetime' => $this->t_updatetime,

            // Relationships
            'periode_audit_iso' => $this->whenLoaded('periodeAuditIso', function () {
                return [
                    'periodeauditiso' => $this->periodeAuditIso->periodeauditiso,
                    'namaperiode' => $this->periodeAuditIso->namaperiode ?? null,
                ];
            }),
        ];
    }
}
