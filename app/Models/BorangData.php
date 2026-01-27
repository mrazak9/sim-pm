<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BorangData extends Model
{
    use HasFactory;

    protected $connection = 'simmutu';
    protected $table = 'mutu.borang_data';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'periodebanpt',
        'kodeunit',
        'kodebanpt',
        'nobutir',
        'c1',
        'c2',
        'c3',
        'c4',
        'c5',
        'c6',
        'c7',
        'c8',
        'c9',
        'c10',
        'c11',
        'c12',
        'c13',
        'c14',
        'c15',
        'c16',
        'c17',
        'c18',
        'c19',
        'c20',
        't_pulltime',
        'pulled_from',
        'notes',
        'created_by',
        'updated_by',
        'is_locked',
        'locked_at',
        'locked_by',
    ];

    protected $casts = [
        't_pulltime' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'locked_at' => 'datetime',
        'is_locked' => 'boolean',
    ];

    /**
     * Relationships
     */
    public function mapping()
    {
        return $this->belongsTo(BorangMapping::class, ['kodebanpt', 'nobutir'], ['kodebanpt', 'nobutir']);
    }

    /**
     * Get all data columns (c1-c20)
     */
    public function getDataColumns(): array
    {
        $data = [];
        for ($i = 1; $i <= 20; $i++) {
            $key = "c{$i}";
            if ($this->$key !== null) {
                $data[$key] = $this->$key;
            }
        }
        return $data;
    }

    /**
     * Get specific column value
     */
    public function getColumn(string $columnName): ?string
    {
        if (preg_match('/^c\d+$/', $columnName)) {
            return $this->$columnName;
        }
        return null;
    }

    /**
     * Set specific column value
     */
    public function setColumn(string $columnName, ?string $value): self
    {
        if (preg_match('/^c\d+$/', $columnName)) {
            $this->$columnName = $value;
        }
        return $this;
    }

    /**
     * Check if data was pulled from external source
     */
    public function wasPulled(): bool
    {
        return $this->t_pulltime !== null;
    }

    /**
     * Check if this record has any data in columns
     */
    public function hasData(): bool
    {
        for ($i = 1; $i <= 20; $i++) {
            $key = "c{$i}";
            if (!empty($this->$key)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Mark data as pulled
     */
    public function markAsPulled(string $pulledFrom = null): self
    {
        $this->t_pulltime = now();
        if ($pulledFrom) {
            $this->pulled_from = $pulledFrom;
        }
        return $this;
    }

    /**
     * Get formatted data with labels
     */
    public function getFormattedData(): array
    {
        $mapping = $this->mapping;
        if (!$mapping) {
            return $this->getDataColumns();
        }

        $formatted = [];
        $labels = $mapping->getColumnLabels();

        foreach ($labels as $columnKey => $label) {
            $formatted[$label] = $this->getColumn($columnKey);
        }

        return $formatted;
    }

    /**
     * Scopes
     */
    public function scopeByPeriode($query, string $periodebanpt)
    {
        return $query->where('periodebanpt', $periodebanpt);
    }

    public function scopeByUnit($query, string $kodeunit)
    {
        return $query->where('kodeunit', $kodeunit);
    }

    public function scopeByEdition($query, string $kodebanpt)
    {
        return $query->where('kodebanpt', $kodebanpt);
    }

    public function scopeByButir($query, string $nobutir)
    {
        return $query->where('nobutir', $nobutir);
    }

    public function scopeByPeriodeAndUnit($query, string $periodebanpt, string $kodeunit)
    {
        return $query->where('periodebanpt', $periodebanpt)
            ->where('kodeunit', $kodeunit);
    }

    public function scopePulled($query)
    {
        return $query->whereNotNull('t_pulltime');
    }

    public function scopeNotPulled($query)
    {
        return $query->whereNull('t_pulltime');
    }

    /**
     * Get data by periode, unit, edition, and butir
     */
    public static function getData(string $periodebanpt, string $kodeunit, string $kodebanpt, string $nobutir): ?self
    {
        return static::where('periodebanpt', $periodebanpt)
            ->where('kodeunit', $kodeunit)
            ->where('kodebanpt', $kodebanpt)
            ->where('nobutir', $nobutir)
            ->first();
    }

    /**
     * Get all data for periode and unit
     */
    public static function getDataByPeriodeAndUnit(string $periodebanpt, string $kodeunit)
    {
        return static::where('periodebanpt', $periodebanpt)
            ->where('kodeunit', $kodeunit)
            ->orderBy('kodebanpt')
            ->orderBy('nobutir')
            ->get();
    }

    /**
     * Get all data for periode, unit, and edition
     */
    public static function getDataByPeriodeUnitAndEdition(string $periodebanpt, string $kodeunit, string $kodebanpt)
    {
        return static::where('periodebanpt', $periodebanpt)
            ->where('kodeunit', $kodeunit)
            ->where('kodebanpt', $kodebanpt)
            ->orderBy('nobutir')
            ->get();
    }

    /**
     * Delete all data for periode and unit
     */
    public static function deleteByPeriodeAndUnit(string $periodebanpt, string $kodeunit): int
    {
        return static::where('periodebanpt', $periodebanpt)
            ->where('kodeunit', $kodeunit)
            ->delete();
    }

    /**
     * Delete all data for periode, unit, and edition
     */
    public static function deleteByPeriodeUnitAndEdition(string $periodebanpt, string $kodeunit, string $kodebanpt): int
    {
        return static::where('periodebanpt', $periodebanpt)
            ->where('kodeunit', $kodeunit)
            ->where('kodebanpt', $kodebanpt)
            ->delete();
    }

    /**
     * Copy data from one periode to another
     */
    public static function copyFromPreviousPeriode(string $fromPeriode, string $toPeriode, string $kodeunit, string $kodebanpt): int
    {
        $sourceData = static::where('periodebanpt', $fromPeriode)
            ->where('kodeunit', $kodeunit)
            ->where('kodebanpt', $kodebanpt)
            ->get();

        $count = 0;
        foreach ($sourceData as $source) {
            $newData = $source->replicate();
            $newData->periodebanpt = $toPeriode;
            $newData->t_pulltime = null; // Reset pull time
            $newData->created_by = auth()->user()->id ?? 'system';
            $newData->updated_by = auth()->user()->id ?? 'system';
            $newData->save();
            $count++;
        }

        return $count;
    }
}

