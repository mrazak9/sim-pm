<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BorangMapping extends Model
{
    use HasFactory;

    protected $connection = 'simmutu';
    protected $table = 'mutu.borang_mapping';
    protected $primaryKey = 'id';
    public $timestamps = true;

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
        'description',
        'is_active',
        'db_connection',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Relationships
     */
    public function borangDatas()
    {
        return $this->hasMany(BorangData::class, ['kodebanpt', 'nobutir'], ['kodebanpt', 'nobutir']);
    }

    public function columns()
    {
        return $this->hasMany(BorangMappingColumn::class, ['kodebanpt', 'nobutir'], ['kodebanpt', 'nobutir']);
    }

    /**
     * Get all column labels (c1-c20)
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
     */
    public function requiresDataPulling(): bool
    {
        return in_array($this->tipejwbn, ['RB', 'IT']) && !empty($this->source_query);
    }

    /**
     * Check if this is text input type
     */
    public function isTextInput(): bool
    {
        return $this->tipejwbn === 'TB';
    }

    /**
     * Check if this is radio button type
     */
    public function isRadioButton(): bool
    {
        return $this->tipejwbn === 'RB';
    }

    /**
     * Check if this is input table type
     */
    public function isInputTable(): bool
    {
        return $this->tipejwbn === 'IT';
    }

    /**
     * Check if this is no answer type
     */
    public function isNoAnswer(): bool
    {
        return $this->tipejwbn === 'NA';
    }

    /**
     * Get the source query for data pulling
     */
    public function getSourceQuery(): ?string
    {
        return $this->source_query;
    }

    /**
     * Scopes
     */
    public function scopeByEdition($query, string $kodebanpt)
    {
        return $query->where('kodebanpt', $kodebanpt);
    }

    public function scopeByButir($query, string $nobutir)
    {
        return $query->where('nobutir', $nobutir);
    }

    public function scopeByAnswerType($query, string $tipejwbn)
    {
        return $query->where('tipejwbn', $tipejwbn);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 'Y');
    }

    public function scopeRequiresDataPulling($query)
    {
        return $query->whereIn('tipejwbn', ['RB', 'IT'])
            ->whereNotNull('source_query');
    }

    /**
     * Get mapping by edition and butir
     */
    public static function getMapping(string $kodebanpt, string $nobutir): ?self
    {
        return static::where('kodebanpt', $kodebanpt)
            ->where('nobutir', $nobutir)
            ->first();
    }

    /**
     * Get all mappings for an edition
     */
    public static function getMappingsByEdition(string $kodebanpt)
    {
        return static::where('kodebanpt', $kodebanpt)
            ->where('is_active', 'Y')
            ->orderBy('nobutir')
            ->get();
    }

    /**
     * Get all available editions
     */
    public static function getAvailableEditions()
    {
        return static::distinct()
            ->select('kodebanpt')
            ->orderBy('kodebanpt')
            ->get();
    }

    /**
     * Get all available answer types
     */
    public static function getAvailableAnswerTypes(): array
    {
        return [
            'TB' => 'Text Box / Text Area',
            'RB' => 'Radio Button',
            'IT' => 'Input Table',
            'NA' => 'No Answer',
        ];
    }
}

