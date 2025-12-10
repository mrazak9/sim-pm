<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AuChecklistResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'nochecklist' => $this->nochecklist,
            'kodelap' => $this->kodelap,
            'standar' => $this->standar,
            'dokumen' => $this->dokumen,
            'nilai' => $this->nilai,
            'referensi' => $this->referensi,
            'jenjang' => $this->jenjang,
            'kategori' => $this->kategori,

            't_username' => $this->t_username,
            't_updatetime' => $this->t_updatetime,
            't_ipaddress' => $this->t_ipaddress,
        ];
    }
}
