<?php

namespace App\Http\Resources\MasterData;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UnitKerjaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     * Hanya field yang ada di tabel gate.ms_unit
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // Fields dari gate.ms_unit
            'id' => $this->id, // kodeunit (PK)
            'kodeunit' => $this->kodeunit,
            'kodeunitparent' => $this->kodeunitparent,
            'namaunit' => $this->namaunit,
            'namasingkat' => $this->namasingkat,
            'level' => $this->level,
            'infoleft' => $this->infoleft,
            'inforight' => $this->inforight,
            'programpend' => $this->programpend,
            'idunit' => $this->idunit,
            'idunitparent' => $this->idunitparent,
            'isakad' => $this->isakad,

            // Alias untuk compatibility dengan frontend
            'kode_unit' => $this->kode_unit,
            'nama_unit' => $this->nama_unit,
            'nama_singkat' => $this->nama_singkat,
            'parent_id' => $this->parent_id,

            // Relationships
            'parent' => $this->whenLoaded('parent', function () {
                return [
                    'id' => $this->parent->id,
                    'kodeunit' => $this->parent->kodeunit,
                    'namaunit' => $this->parent->namaunit,
                    'kode_unit' => $this->parent->kode_unit,
                    'nama_unit' => $this->parent->nama_unit,
                    'level' => $this->parent->level,
                ];
            }),
            'children' => UnitKerjaResource::collection($this->whenLoaded('children')),
            'children_count' => $this->when(isset($this->children), function () {
                return $this->children->count();
            }),

            // Computed fields
            'is_active' => $this->is_active, // Semua true
        ];
    }
}
