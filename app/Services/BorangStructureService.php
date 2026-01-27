<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class BorangStructureService
{
    /**
     * Build hierarchical structure from flat data
     * 
     * @param array $flatData Array of butir data
     * @param string|null $parentNobutir Parent nobutir to start from
     * @return array Hierarchical structure
     */
    public function buildHierarchy(array $flatData, ?string $parentNobutir = null): array
    {
        $result = [];
        $normalizedParent = $this->normalizeKey($parentNobutir);

        foreach ($flatData as $item) {
            // Convert to array if it's an object
            $item = is_object($item) ? (array) $item : $item;

            // Check if this item belongs to the current parent
            $item['nobutir'] = $this->normalizeKey($item['nobutir'] ?? null);
            $itemParent = $this->normalizeKey($item['parentnobutir'] ?? null);

            if ($itemParent === $normalizedParent) {
                // Add children recursively
                $item['children'] = $this->buildHierarchy($flatData, $item['nobutir']);
                $result[] = $item;
            }
        }

        return $result;
    }

    /**
     * Normalize parent references when parentnobutir is missing.
     *
     * @param array $flatData Array of butir data
     * @return array Updated flat data with inferred parents
     */
    private function normalizeParentReferences(array $flatData): array
    {
        $nobutirSet = [];
        foreach ($flatData as $item) {
            $item = is_object($item) ? (array) $item : $item;
            $normalizedNobutir = $this->normalizeKey($item['nobutir'] ?? null);
            if (!empty($normalizedNobutir)) {
                $nobutirSet[$normalizedNobutir] = true;
            }
        }

        foreach ($flatData as &$item) {
            $item = is_object($item) ? (array) $item : $item;
            $item['nobutir'] = $this->normalizeKey($item['nobutir'] ?? null);
            $item['parentnobutir'] = $this->normalizeKey($item['parentnobutir'] ?? null);
            $parent = $item['parentnobutir'] ?? null;
            if (!empty($parent)) {
                continue;
            }
            $nobutir = $item['nobutir'] ?? '';
            $dotPos = strrpos($nobutir, '.');
            if ($dotPos === false) {
                continue;
            }
            $candidate = substr($nobutir, 0, $dotPos);
            if (!empty($candidate) && isset($nobutirSet[$candidate])) {
                $item['parentnobutir'] = $candidate;
            }
        }
        unset($item);

        return $flatData;
    }

    /**
     * Normalize butir keys to avoid whitespace mismatches.
     *
     * @param string|null $value
     * @return string|null
     */
    private function normalizeKey(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $normalized = trim($value);
        return $normalized === '' ? null : $normalized;
    }

    /**
     * Get butir by level
     * 
     * @param array $data Flat or hierarchical data
     * @param int $level Level to filter
     * @return array Filtered butir
     */
    public function getByLevel(array $data, int $level): array
    {
        $result = [];

        foreach ($data as $item) {
            $item = is_object($item) ? (array) $item : $item;

            if (isset($item['level']) && $item['level'] == $level) {
                $result[] = $item;
            }

            // Check children recursively
            if (isset($item['children']) && is_array($item['children'])) {
                $childResults = $this->getByLevel($item['children'], $level);
                $result = array_merge($result, $childResults);
            }
        }

        return $result;
    }

    /**
     * Get children of a parent butir
     * 
     * @param array $data Flat data
     * @param string $parentNobutir Parent nobutir
     * @return array Children butir
     */
    public function getChildren(array $data, string $parentNobutir): array
    {
        $result = [];

        foreach ($data as $item) {
            $item = is_object($item) ? (array) $item : $item;

            if (isset($item['parentnobutir']) && $item['parentnobutir'] === $parentNobutir) {
                $result[] = $item;
            }
        }

        return $result;
    }

    /**
     * Filter butir by role (optional feature)
     * 
     * @param array $data Butir data
     * @param string $role User role
     * @return array Filtered butir
     */
    public function filterByRole(array $data, string $role): array
    {
        // For now, return all data
        // This can be extended based on role-based access control requirements
        return $data;
    }

    /**
     * Get structure for a specific edition (kodebanpt)
     * 
     * @param string $kodebanpt Edition code
     * @param bool $useCache Whether to use cache
     * @return array Hierarchical structure
     */
    public function getStructure(string $kodebanpt, bool $useCache = true): array
    {
        $cacheKey = "borang_structure_{$kodebanpt}";

        if ($useCache && Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            // Fetch flat data from database
            $flatData = DB::connection('simmutu')
                ->table('mutu.bp_butirbanpt')
                ->select([
                    'nobutir',
                    'kodebanpt',
                    'parentnobutir',
                    'level',
                    'butirbanpt',
                    'uraian',
                    'sumberdata',
                    'tipejwbn',
                    'ismenu',
                    'islampiran',
                    'keterangan',
                    'satuan',
                    'nourut',
                ])
                ->where('kodebanpt', $kodebanpt)
                ->orderBy('nourut', 'asc')
                ->orderBy('nobutir', 'asc')
                ->get()
                ->toArray();

            // Convert to array
            $flatData = array_map(function ($item) {
                return (array) $item;
            }, $flatData);

            // Fill missing parent references based on nobutir pattern
            $flatData = $this->normalizeParentReferences($flatData);

            // Build hierarchy
            $structure = $this->buildHierarchy($flatData);

            // Cache for 1 hour
            if ($useCache) {
                Cache::put($cacheKey, $structure, 3600);
            }

            return $structure;
        } catch (\Exception $e) {
            Log::error('Failed to get borang structure', [
                'kodebanpt' => $kodebanpt,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }

    /**
     * Get flat list of all butir for an edition
     * 
     * @param string $kodebanpt Edition code
     * @return array Flat list of butir
     */
    public function getFlatList(string $kodebanpt): array
    {
        try {
            $data = DB::connection('simmutu')
                ->table('mutu.bp_butirbanpt')
                ->select([
                    'nobutir',
                    'kodebanpt',
                    'parentnobutir',
                    'level',
                    'butirbanpt',
                    'uraian',
                    'tipejwbn',
                    'nourut',
                ])
                ->where('kodebanpt', $kodebanpt)
                ->orderBy('nourut', 'asc')
                ->orderBy('nobutir', 'asc')
                ->get()
                ->toArray();

            return array_map(function ($item) {
                return (array) $item;
            }, $data);
        } catch (\Exception $e) {
            Log::error('Failed to get flat list', [
                'kodebanpt' => $kodebanpt,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Clear cache for a specific edition
     * 
     * @param string $kodebanpt Edition code
     * @return void
     */
    public function clearCache(string $kodebanpt): void
    {
        $cacheKey = "borang_structure_{$kodebanpt}";
        Cache::forget($cacheKey);
    }

    /**
     * Get butir count by level
     * 
     * @param string $kodebanpt Edition code
     * @return array Count by level
     */
    public function getCountByLevel(string $kodebanpt): array
    {
        try {
            $counts = DB::connection('simmutu')
                ->table('mutu.bp_butirbanpt')
                ->select('level', DB::raw('COUNT(*) as count'))
                ->where('kodebanpt', $kodebanpt)
                ->groupBy('level')
                ->orderBy('level')
                ->get()
                ->pluck('count', 'level')
                ->toArray();

            return $counts;
        } catch (\Exception $e) {
            Log::error('Failed to get count by level', [
                'kodebanpt' => $kodebanpt,
                'error' => $e->getMessage(),
            ]);

            return [];
        }
    }
}

