<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AuLaporanAuditResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'kodelap' => $this->kodelap,
            'periodeaudit' => $this->periodeaudit,
            'kodeunit' => $this->kodeunit,
            'keterangan' => $this->keterangan,
            'isselesai' => $this->isselesai,
            'maksudaudit' => $this->maksudaudit,
            'tujuanaudit' => $this->tujuanaudit,
            'ruanglingkupaudit' => $this->ruanglingkupaudit,
            'tglaudit' => $this->tglaudit?->format('Y-m-d'),
            'tglberitaacara' => $this->tglberitaacara?->format('Y-m-d'),
            'ketuabpm' => $this->ketuabpm,
            'kesimpulan' => $this->kesimpulan,
            'tglttdlaporan' => $this->tglttdlaporan?->format('Y-m-d'),
            'ketuatim' => $this->ketuatim,
            'rekomendasi' => $this->rekomendasi,
            'tglauditakhir' => $this->tglauditakhir?->format('Y-m-d'),

            // Relationships
            'periode_audit' => $this->whenLoaded('periodeAudit', function () {
                return [
                    'periodeaudit' => $this->periodeAudit->periodeaudit,
                    'keterangan' => $this->periodeAudit->keterangan,
                    'tglawal' => $this->periodeAudit->tglawal?->format('Y-m-d'),
                    'tglakhir' => $this->periodeAudit->tglakhir?->format('Y-m-d'),
                    'isaktif' => $this->periodeAudit->isaktif,
                ];
            }),

            'unit' => $this->whenLoaded('unit', function () {
                return [
                    'kodeunit' => $this->unit->kodeunit,
                    'namaunit' => $this->unit->namaunit,
                ];
            }),

            'pelaksanaan' => AuPelaksanaanResource::collection($this->whenLoaded('pelaksanaan')),
            'jadwal_audit' => $this->whenLoaded('jadwalAudit'),
            'checklist' => $this->whenLoaded('checklist'),
            'saran_audit' => $this->whenLoaded('saranAudit'),
            'temuan_audit' => $this->whenLoaded('temuanAudit'),

            // Audit trail
            't_username' => $this->t_username,
            't_updatetime' => $this->t_updatetime,
            't_ipaddress' => $this->t_ipaddress,
        ];
    }
}
