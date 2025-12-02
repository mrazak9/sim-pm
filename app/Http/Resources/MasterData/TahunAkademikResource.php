<?php

namespace App\Http\Resources\MasterData;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TahunAkademikResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // Legacy fields
            'id' => $this->idperiode,
            'idperiode' => $this->idperiode,
            'namaperiode' => $this->namaperiode,

            // Mapped fields for frontend compatibility
            'kode_tahun' => $this->kode_tahun,
            'nama_tahun' => $this->nama_tahun,
            'semester' => $this->semester,
            'semester_code' => $this->semester_code,
            'tahun' => $this->tahun,
            'semester_label' => $this->getSemesterLabel(),

            // Legacy tidak punya tanggal
            'tanggal_mulai' => null,
            'tanggal_mulai_formatted' => null,
            'tanggal_selesai' => null,
            'tanggal_selesai_formatted' => null,
            'periode' => $this->namaperiode,

            // Status (approximate)
            'is_current' => $this->isCurrent(),
            'is_upcoming' => $this->getIsUpcoming(),
            'is_past' => $this->getIsPast(),
            'status_label' => $this->getStatusLabel(),
            'is_active' => true, // Legacy tidak punya is_active

            // Label for dropdown
            'label' => $this->namaperiode,

            // Audit fields
            't_username' => $this->t_username ?? null,
            't_updatetime' => $this->t_updatetime ?? null,
            'created_at' => null,
            'updated_at' => $this->t_updatetime ?? null,
        ];
    }

    /**
     * Get semester label
     */
    private function getSemesterLabel(): string
    {
        return match ($this->semester) {
            'Gasal' => 'Semester Gasal',
            'Genap' => 'Semester Genap',
            'Pendek' => 'Semester Pendek',
            default => $this->semester ?? '-',
        };
    }

    /**
     * Check if upcoming period (approximate)
     */
    private function getIsUpcoming(): bool
    {
        $currentYear = date('Y');
        $currentMonth = (int) date('m');

        // Determine current semester code
        if ($currentMonth >= 8 && $currentMonth <= 12) {
            $currentCode = $currentYear . '1';
        } elseif ($currentMonth >= 2 && $currentMonth <= 7) {
            $currentCode = ($currentYear - 1) . '2';
        } else {
            $currentCode = ($currentYear - 1) . '3';
        }

        return $this->idperiode > $currentCode;
    }

    /**
     * Check if past period (approximate)
     */
    private function getIsPast(): bool
    {
        $currentYear = date('Y');
        $currentMonth = (int) date('m');

        // Determine current semester code
        if ($currentMonth >= 8 && $currentMonth <= 12) {
            $currentCode = $currentYear . '1';
        } elseif ($currentMonth >= 2 && $currentMonth <= 7) {
            $currentCode = ($currentYear - 1) . '2';
        } else {
            $currentCode = ($currentYear - 1) . '3';
        }

        return $this->idperiode < $currentCode;
    }

    /**
     * Get status label
     */
    private function getStatusLabel(): string
    {
        if ($this->isCurrent()) {
            return 'Sedang Berlangsung';
        } elseif ($this->getIsUpcoming()) {
            return 'Akan Datang';
        } elseif ($this->getIsPast()) {
            return 'Selesai';
        }

        return '-';
    }
}
