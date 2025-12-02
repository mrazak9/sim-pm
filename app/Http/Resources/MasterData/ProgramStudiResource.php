<?php

namespace App\Http\Resources\MasterData;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProgramStudiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     * Sesuai dengan struktur tabel aipt.ak_prodi
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // Primary fields dari aipt.ak_prodi
            'id' => $this->id, // epskodeprodi
            'epskodeprodi' => $this->epskodeprodi,
            'nama_program_studi' => $this->nama_program_studi,
            'kode_jenjang_studi' => $this->kode_jenjang_studi,
            'kodeunit' => $this->kodeunit,
            'gelar' => $this->gelar,
            'deskgelar' => $this->deskgelar,
            'statusbuka' => $this->statusbuka,
            'statusakreditasi' => $this->statusakreditasi,
            'kode_akreditasi' => $this->kode_akreditasi,

            // Additional fields dari legacy
            'tgl_berdiri' => $this->tgl_berdiri?->format('Y-m-d'),
            'sks_lulus' => $this->sks_lulus,
            'no_sk_ban' => $this->no_sk_ban,
            'tgl_sk_ban' => $this->tgl_sk_ban?->format('Y-m-d'),
            'tgl_akhir_sk_ban' => $this->tgl_akhir_sk_ban?->format('Y-m-d'),
            'visi' => $this->visi,
            'misi' => $this->misi,
            'tujuan' => $this->tujuan,
            'deskgelaren' => $this->deskgelaren,
            'min_sks_sidang' => $this->min_sks_sidang,

            // Alias untuk compatibility dengan frontend
            'kode_prodi' => $this->kode_prodi,
            'nama_prodi' => $this->nama_prodi,
            'jenjang' => $this->jenjang,
            'jenjang_label' => $this->getJenjangLabel(),
            'unit_kerja_id' => $this->unit_kerja_id,
            'akreditasi' => $this->akreditasi,
            'peringkat_akreditasi' => $this->peringkat_akreditasi,
            'deskripsi_gelar' => $this->deskripsi_gelar,
            'is_active' => $this->is_active,

            // Relationships
            'unit_kerja' => $this->whenLoaded('unitKerja', function () {
                return [
                    'id' => $this->unitKerja->id,
                    'kodeunit' => $this->unitKerja->kodeunit,
                    'namaunit' => $this->unitKerja->namaunit,
                    'kode_unit' => $this->unitKerja->kode_unit,
                    'nama_unit' => $this->unitKerja->nama_unit,
                    'level' => $this->unitKerja->level,
                ];
            }),

            // Computed fields
            'created_at' => null, // Tidak ada timestamps
            'updated_at' => null, // Tidak ada timestamps
        ];
    }

    /**
     * Get jenjang label in Indonesian
     */
    private function getJenjangLabel(): string
    {
        $jenjang = $this->jenjang; // Gunakan accessor

        $labels = [
            'D3' => 'Diploma III',
            'D4' => 'Diploma IV',
            'S1' => 'Sarjana',
            'S2' => 'Magister',
            'S3' => 'Doktor',
        ];

        return $labels[$jenjang] ?? $jenjang;
    }
}
