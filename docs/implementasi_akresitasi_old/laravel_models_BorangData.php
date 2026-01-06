<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * BorangData Model
 * 
 * Stores data from input/pulling of accreditation criteria filling
 * Uses flat structure with c1-c20 columns for flexibility
 * 
 * @property int $id
 * @property string $periodebanpt - Accreditation period (FK)
 * @property string $kodeunit - Work unit code (FK)
 * @property string $kodebanpt - Accreditation edition code (FK)
 * @property string $nobutir - Criteria number (FK)
 * @property string|null $c1 - Data column 1
 * @property string|null $c2 - Data column 2
 * @property string|null $c3 - Data column 3
 * @property string|null $c4 - Data column 4
 * @property string|null $c5 - Data column 5
 * @property string|null $c6 - Data column 6
 * @property string|null $c7 - Data column 7
 * @property string|null $c8 - Data column 8
 * @property string|null $c9 - Data column 9
 * @property string|null $c10 - Data column 10
 * @property string|null $c11 - Data column 11
 * @property string|null $c12 - Data column 12
 * @property string|null $c13 - Data column 13
 * @property string|null $c14 - Data column 14
 * @property string|null $c15 - Data column 15
 * @property string|null $c16 - Data column 16
 * @property string|null $c17 - Data column 17
 * @property string|null $c18 - Data column 18
 * @property string|null $c19 - Data column 19
 * @property string|null $c20 - Data column 20
 * @property \Illuminate\Support\Carbon|null $t_pulltime - Timestamp when data was pulled from external DB
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class BorangData extends Model
{
    use HasFactory;

    protected $table = 'borang_data';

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
    ];

    protected $casts = [
        't_pulltime' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get all data columns as array
     * 
     * @return array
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
     * Get specific data column value
     * 
     * @param string $column - Column name (c1, c2, etc)
     * @return string|null
     */
    public function getColumn($column): ?string
    {
        return $this->$column ?? null;
    }

    /**
     * Set specific data column value
     * 
     * @param string $column - Column name (c1, c2, etc)
     * @param string|null $value
     * @return $this
     */
    public function setColumn($column, $value = null)
    {
        $this->$column = $value;
        return $this;
    }

    /**
     * Get related mapping configuration
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function mapping()
    {
        return $this->belongsTo(BorangMapping::class, ['kodebanpt', 'nobutir'], ['kodebanpt', 'nobutir']);
    }

    /**
     * Scope: Filter by period
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $periodebanpt
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByPeriod($query, $periodebanpt)
    {
        return $query->where('periodebanpt', $periodebanpt);
    }

    /**
     * Scope: Filter by work unit
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $kodeunit
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByUnit($query, $kodeunit)
    {
        return $query->where('kodeunit', $kodeunit);
    }

    /**
     * Scope: Filter by accreditation edition
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $kodebanpt
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByEdition($query, $kodebanpt)
    {
        return $query->where('kodebanpt', $kodebanpt);
    }

    /**
     * Scope: Filter by criteria number
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $nobutir
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByCriteria($query, $nobutir)
    {
        return $query->where('nobutir', $nobutir);
    }

    /**
     * Scope: Filter by period, unit, edition, and criteria
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $periodebanpt
     * @param string $kodeunit
     * @param string $kodebanpt
     * @param string $nobutir
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByKey($query, $periodebanpt, $kodeunit, $kodebanpt, $nobutir)
    {
        return $query->where('periodebanpt', $periodebanpt)
            ->where('kodeunit', $kodeunit)
            ->where('kodebanpt', $kodebanpt)
            ->where('nobutir', $nobutir);
    }

    /**
     * Scope: Filter by period and unit
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $periodebanpt
     * @param string $kodeunit
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByPeriodAndUnit($query, $periodebanpt, $kodeunit)
    {
        return $query->where('periodebanpt', $periodebanpt)
            ->where('kodeunit', $kodeunit);
    }

    /**
     * Check if data was pulled from external database
     * 
     * @return bool
     */
    public function wasPulled(): bool
    {
        return $this->t_pulltime !== null;
    }

    /**
     * Mark data as pulled
     * 
     * @return $this
     */
    public function markAsPulled()
    {
        $this->t_pulltime = now();
        return $this;
    }
}
