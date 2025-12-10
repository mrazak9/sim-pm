<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AuTemuanAuditResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'notemuan' => $this->notemuan,
            'kodelap' => $this->kodelap,
            'auditee' => $this->auditee,
            'lingkupaudit' => $this->lingkupaudit,
            'bagian' => $this->bagian,
            'tglaudit' => $this->tglaudit?->format('Y-m-d'),
            'wakilmanajemen' => $this->wakilmanajemen,
            'kriteria' => $this->kriteria,
            'statuskoreksi' => $this->statuskoreksi,
            'mayor' => $this->mayor,
            'minor' => $this->minor,
            'observasi' => $this->observasi,

            // Relationships
            'uraian' => $this->whenLoaded('uraian', function () {
                return $this->uraian->map(fn($item) => [
                    'kodeuraian' => $item->kodeuraian,
                    'uraian' => $item->uraian,
                ]);
            }),
            'akar_penyebab' => $this->whenLoaded('akarPenyebab', function () {
                return $this->akarPenyebab->map(fn($item) => [
                    'kodeakarpenyebab' => $item->kodeakarpenyebab,
                    'akarpenyebab' => $item->akarpenyebab,
                ]);
            }),
            'analisis_penyebab' => $this->whenLoaded('analisisPenyebab', function () {
                return $this->analisisPenyebab->map(fn($item) => [
                    'kodeanalispenyebab' => $item->kodeanalispenyebab,
                    'analispenyebab' => $item->analispenyebab,
                ]);
            }),
            'akibat' => $this->whenLoaded('akibat', function () {
                return $this->akibat->map(fn($item) => [
                    'kodeakibat' => $item->kodeakibat,
                    'akibat' => $item->akibat,
                ]);
            }),
            'saran_perbaikan' => $this->whenLoaded('saranPerbaikan', function () {
                return $this->saranPerbaikan->map(fn($item) => [
                    'kodesaranperbaikan' => $item->kodesaranperbaikan,
                    'saranperbaikan' => $item->saranperbaikan,
                ]);
            }),
            'tindakan_koreksi' => $this->whenLoaded('tindakanKoreksi', function () {
                return $this->tindakanKoreksi->map(fn($item) => [
                    'kodetindakankoreksi' => $item->kodetindakankoreksi,
                    'tindakankoreksi' => $item->tindakankoreksi,
                ]);
            }),

            't_username' => $this->t_username,
            't_updatetime' => $this->t_updatetime,
            't_ipaddress' => $this->t_ipaddress,
        ];
    }
}
