<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DataSourceMapping extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'type',
        'connection',
        'table_name',
        'column_mappings',
        'default_filters',
        'description',
        'is_active',
        'priority',
    ];

    protected $casts = [
        'column_mappings' => 'array',
        'default_filters' => 'array',
        'is_active' => 'boolean',
        'priority' => 'integer',
    ];

    /**
     * Scope untuk filter berdasarkan type dan connection
     */
    public function scopeForTypeAndConnection($query, string $type, string $connection)
    {
        return $query->where('type', $type)
            ->where('connection', $connection)
            ->where('is_active', true)
            ->orderBy('priority', 'desc');
    }

    /**
     * Get mapping dengan priority tertinggi untuk type dan connection tertentu
     */
    public static function getMapping(string $type, string $connection): ?self
    {
        return static::forTypeAndConnection($type, $connection)->first();
    }

    /**
     * Get semua available types
     */
    public static function getAvailableTypes(): array
    {
        return [
            'mahasiswa' => 'Data Mahasiswa',
            'dosen' => 'Data Dosen',
            'penelitian' => 'Data Penelitian',
            'pengabdian' => 'Data Pengabdian',
            'publikasi' => 'Data Publikasi',
            'lulusan' => 'Data Lulusan',
            'custom' => 'Custom Query',
        ];
    }

    /**
     * Get semua available connections
     */
    public static function getAvailableConnections(): array
    {
        return [
            'siakad' => 'SIAKAD',
            'gate' => 'GATE',
            'simmutu' => 'SIMMUTU',
            'mutu' => 'Mutu',
        ];
    }
}
