<?php

namespace App\Repositories;

use App\Models\TahunAkademik;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class TahunAkademikRepository
{
    protected TahunAkademik $model;

    public function __construct(TahunAkademik $model)
    {
        $this->model = $model;
    }

    /**
     * Get all tahun akademik with filters and pagination
     */
    public function getAll(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->newQuery();

        // Filter by semester
        if (isset($filters['semester']) && $filters['semester']) {
            $query->bySemester($filters['semester']);
        }

        // Filter by tahun
        if (isset($filters['tahun']) && $filters['tahun']) {
            $query->byTahun($filters['tahun']);
        }

        // Search
        if (isset($filters['search']) && $filters['search']) {
            $query->search($filters['search']);
        }

        return $query->orderByDesc('idperiode')->paginate($perPage);
    }

    /**
     * Find tahun akademik by ID (idperiode)
     */
    public function findById(string $id): ?TahunAkademik
    {
        return $this->model->where('idperiode', $id)->first();
    }

    /**
     * Create new tahun akademik
     */
    public function create(array $data): TahunAkademik
    {
        $tahunAkademik = new TahunAkademik();
        $tahunAkademik->idperiode = $data['kode_tahun'] ?? $data['idperiode'];
        $tahunAkademik->namaperiode = $data['nama_tahun'] ?? $data['namaperiode'];
        $tahunAkademik->t_username = $data['t_username'] ?? auth()->user()?->username ?? 'system';
        $tahunAkademik->t_ipaddress = request()->ip() ?? '127.0.0.1';
        $tahunAkademik->t_updatetime = now()->format('Y-m-d H:i:s');
        $tahunAkademik->save();

        return $tahunAkademik;
    }

    /**
     * Update tahun akademik
     */
    public function update(TahunAkademik $tahunAkademik, array $data): TahunAkademik
    {
        if (isset($data['nama_tahun'])) {
            $tahunAkademik->namaperiode = $data['nama_tahun'];
        }
        if (isset($data['namaperiode'])) {
            $tahunAkademik->namaperiode = $data['namaperiode'];
        }

        $tahunAkademik->t_username = $data['t_username'] ?? auth()->user()?->username ?? 'system';
        $tahunAkademik->t_ipaddress = request()->ip() ?? '127.0.0.1';
        $tahunAkademik->t_updatetime = now()->format('Y-m-d H:i:s');
        $tahunAkademik->save();

        return $tahunAkademik->fresh();
    }

    /**
     * Delete tahun akademik
     */
    public function delete(TahunAkademik $tahunAkademik): bool
    {
        return $tahunAkademik->delete();
    }

    /**
     * Check if kode_tahun (idperiode) already exists
     */
    public function kodeExists(string $kode, ?string $exceptId = null): bool
    {
        $query = $this->model->where('idperiode', $kode);

        if ($exceptId) {
            $query->where('idperiode', '!=', $exceptId);
        }

        return $query->exists();
    }

    /**
     * Get all tahun akademik (legacy tidak punya is_active, return semua)
     */
    public function getActive(): Collection
    {
        return $this->model->orderByDesc('idperiode')->get();
    }

    /**
     * Get current tahun akademik (approximate based on current date)
     */
    public function getCurrent(): ?TahunAkademik
    {
        $currentYear = date('Y');
        $currentMonth = (int) date('m');

        // Determine current semester based on month
        if ($currentMonth >= 8 && $currentMonth <= 12) {
            $expectedCode = $currentYear . '1'; // Gasal
        } elseif ($currentMonth >= 2 && $currentMonth <= 7) {
            $expectedCode = ($currentYear - 1) . '2'; // Genap
        } else {
            $expectedCode = ($currentYear - 1) . '3'; // Pendek
        }

        return $this->model->where('idperiode', $expectedCode)->first();
    }

    /**
     * Get upcoming tahun akademik
     */
    public function getUpcoming(): ?TahunAkademik
    {
        $currentYear = date('Y');
        $currentMonth = (int) date('m');

        // Determine next semester
        if ($currentMonth >= 8 && $currentMonth <= 12) {
            $nextCode = $currentYear . '2'; // Next is Genap
        } elseif ($currentMonth >= 2 && $currentMonth <= 7) {
            $nextCode = $currentYear . '1'; // Next is Gasal
        } else {
            $nextCode = ($currentYear - 1) . '2'; // Next is Genap
        }

        return $this->model->where('idperiode', $nextCode)->first();
    }

    /**
     * Get tahun akademik by semester
     */
    public function getBySemester(string $semester): Collection
    {
        return $this->model->bySemester($semester)
            ->orderByDesc('idperiode')
            ->get();
    }

    /**
     * Get statistics
     */
    public function getStatistics(): array
    {
        $total = $this->model->count();

        // Count by semester
        $gasal = $this->model->where('idperiode', 'LIKE', '%1')->count();
        $genap = $this->model->where('idperiode', 'LIKE', '%2')->count();
        $pendek = $this->model->where('idperiode', 'LIKE', '%3')->count();

        return [
            'total' => $total,
            'active' => $total, // Legacy tidak punya is_active
            'inactive' => 0,
            'current' => $this->getCurrent() ? 1 : 0,
            'by_semester' => [
                'Gasal' => $gasal,
                'Genap' => $genap,
                'Pendek' => $pendek,
            ],
        ];
    }

    /**
     * Get distinct years
     */
    public function getDistinctYears(): array
    {
        return $this->model
            ->selectRaw("DISTINCT LEFT(idperiode, 4) as tahun")
            ->orderByDesc('tahun')
            ->pluck('tahun')
            ->toArray();
    }
}
