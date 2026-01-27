<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BorangMappingColumn extends Model
{
    use HasFactory;

    protected $connection = 'simmutu';
    protected $table = 'mutu.borang_mapping_columns';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'kodebanpt',
        'nobutir',
        'column_number',
        'label',
        'column_type',
        'is_pulled',
        'source_column',
        'options',
        'is_active',
    ];

    protected $casts = [
        'options' => 'array',
    ];

    /**
     * Relationships
     */
    public function mapping()
    {
        return $this->belongsTo(BorangMapping::class, ['kodebanpt', 'nobutir'], ['kodebanpt', 'nobutir']);
    }

    /**
     * Scopes
     */
    public function scopeByMapping($query, string $kodebanpt, string $nobutir)
    {
        return $query->where('kodebanpt', $kodebanpt)
            ->where('nobutir', $nobutir)
            ->orderBy('column_number');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 'Y');
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('column_type', $type);
    }

    /**
     * Get all columns for a mapping
     */
    public static function getColumnsByMapping(string $kodebanpt, string $nobutir)
    {
        return static::where('kodebanpt', $kodebanpt)
            ->where('nobutir', $nobutir)
            ->where('is_active', 'Y')
            ->orderBy('column_number')
            ->get();
    }

    /**
     * Get column by mapping and column number
     */
    public static function getColumn(string $kodebanpt, string $nobutir, int $columnNumber)
    {
        return static::where('kodebanpt', $kodebanpt)
            ->where('nobutir', $nobutir)
            ->where('column_number', $columnNumber)
            ->first();
    }

    /**
     * Check if column is pulled from query
     */
    public function isPulled(): bool
    {
        return $this->is_pulled === 'Y';
    }

    /**
     * Check if column is manual input
     */
    public function isManualInput(): bool
    {
        return $this->is_pulled === 'N';
    }

    /**
     * Check if column type is text input (TB or TA)
     */
    public function isTextInput(): bool
    {
        return in_array($this->column_type, ['TB', 'TA']);
    }

    /**
     * Check if column type is radio button
     */
    public function isRadioButton(): bool
    {
        return $this->column_type === 'RB';
    }

    /**
     * Check if column type is input table
     */
    public function isInputTable(): bool
    {
        return $this->column_type === 'IT';
    }

    /**
     * Check if column type is no answer
     */
    public function isNoAnswer(): bool
    {
        return $this->column_type === 'NA';
    }

    /**
     * Get column key (c1, c2, ... c20)
     */
    public function getColumnKey(): string
    {
        return "c{$this->column_number}";
    }
}

