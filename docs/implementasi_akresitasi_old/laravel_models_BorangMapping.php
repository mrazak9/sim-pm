<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * BorangMapping Model
 * 
 * Stores configuration/metadata for each accreditation criteria
 * Maps butir (criteria) to form input types and data sources
 * 
 * @property int $id
 * @property string $kodebanpt - Accreditation edition code (3A, 3B, 2025, etc)
 * @property string $nobutir - Criteria number (1, 1.a, 1.a.1, etc)
 * @property string $tipejwbn - Answer type (TB, RB, IT, NA)
 * @property string|null $c1_label - Label for column c1
 * @property string|null $c2_label - Label for column c2
 * @property string|null $c3_label - Label for column c3
 * @property string|null $c4_label - Label for column c4
 * @property string|null $c5_label - Label for column c5
 * @property string|null $c6_label - Label for column c6
 * @property string|null $c7_label - Label for column c7
 * @property string|null $c8_label - Label for column c8
 * @property string|null $c9_label - Label for column c9
 * @property string|null $c10_label - Label for column c10
 * @property string|null $c11_label - Label for column c11
 * @property string|null $c12_label - Label for column c12
 * @property string|null $c13_label - Label for column c13
 * @property string|null $c14_label - Label for column c14
 * @property string|null $c15_label - Label for column c15
 * @property string|null $c16_label - Label for column c16
 * @property string|null $c17_label - Label for column c17
 * @property string|null $c18_label - Label for column c18
 * @property string|null $c19_label - Label for column c19
 * @property string|null $c20_label - Label for column c20
 * @property string|null $source_query - SQL query to pull data from external database
 * @property string|null $source_table - Source table name
 * @property string|null $is_complex - Y/N flag for complex queries
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class BorangMapping extends Model
{
    use HasFactory;

    protected $table = 'borang_mapping';

    protected $fillable = [
        'kodebanpt',
        'nobutir',
        'tipejwbn',
        'c1_label',
        'c2_label',
        'c3_label',
        'c4_label',
        'c5_label',
        'c6_label',
        'c7_label',
        'c8_label',
        'c9_label',
        'c10_label',
        'c11_label',
        'c12_label',
        'c13_label',
        'c14_label',
        'c15_label',
        'c16_label',
        'c17_label',
        'c18_label',
        'c19_label',
        'c20_label',
        'source_query',
        'source_table',
        'is_complex',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get all column labels as array
     * 
     * @return array
     */
    public function getColumnLabels(): array
    {
        $labels = [];
        for ($i = 1; $i <= 20; $i++) {
            $key = "c{$i}_label";
            if ($this->$key) {
                $labels["c{$i}"] = $this->$key;
            }
        }
        return $labels;
    }

    /**
     * Check if this mapping requires data pulling
     * 
     * @return bool
     */
    public function requiresDataPulling(): bool
    {
        return in_array($this->tipejwbn, ['RB', 'IT']) && !empty($this->source_query);
    }

    /**
     * Check if this is a text input type
     * 
     * @return bool
     */
    public function isTextInput(): bool
    {
        return $this->tipejwbn === 'TB';
    }

    /**
     * Check if this is a radio button type
     * 
     * @return bool
     */
    public function isRadioButton(): bool
    {
        return $this->tipejwbn === 'RB';
    }

    /**
     * Check if this is an input table type
     * 
     * @return bool
     */
    public function isInputTable(): bool
    {
        return $this->tipejwbn === 'IT';
    }

    /**
     * Check if this is a no-answer type
     * 
     * @return bool
     */
    public function isNoAnswer(): bool
    {
        return $this->tipejwbn === 'NA';
    }

    /**
     * Get related borang data records
     * 
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function borangData()
    {
        return $this->hasMany(BorangData::class, ['kodebanpt', 'nobutir'], ['kodebanpt', 'nobutir']);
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
     * Scope: Filter by answer type
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $tipejwbn
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByAnswerType($query, $tipejwbn)
    {
        return $query->where('tipejwbn', $tipejwbn);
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
}
