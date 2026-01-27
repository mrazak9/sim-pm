<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AuAuditext extends Model
{
    protected $connection = 'simmutu';
    protected $table = 'mutu.au_auditext';
    protected $primaryKey = 'idauditext';
    public $timestamps = false;

    protected $fillable = [
        'lembaga',
        'tglakhir',
        'opini',
        'keterangan',
        'fileauditext',
    ];

    /**
     * Get paginated data with filters and sorting
     */
    public static function getPagerData($params = [])
    {
        $page = $params['page'] ?? 1;
        $perPage = $params['per_page'] ?? 10;
        $sortBy = $params['sort_by'] ?? 'idauditext';
        $sortOrder = $params['sort_order'] ?? 'desc';
        $filters = $params['filters'] ?? [];

        $query = DB::connection('simmutu')
            ->table('mutu.au_auditext')
            ->select('*');

        // Apply filters
        if (!empty($filters)) {
            foreach ($filters as $filter) {
                $column = $filter['column'] ?? null;
                $value = $filter['value'] ?? null;
                $operator = $filter['operator'] ?? 'ILIKE';

                if ($column && $value !== null && $value !== '') {
                    if ($operator === 'ILIKE') {
                        $query->where($column, 'ILIKE', '%' . $value . '%');
                    } else {
                        $query->where($column, $operator, $value);
                    }
                }
            }
        }

        // Get total count
        $total = $query->count();

        // Apply sorting
        $query->orderBy($sortBy, $sortOrder);

        // Apply pagination
        $offset = ($page - 1) * $perPage;
        $data = $query->offset($offset)->limit($perPage)->get();

        return [
            'data' => $data,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
            'from' => $offset + 1,
            'to' => min($offset + $perPage, $total),
        ];
    }

    /**
     * Get single record by ID
     */
    public static function getById($id)
    {
        return DB::connection('simmutu')
            ->table('mutu.au_auditext')
            ->where('idauditext', $id)
            ->first();
    }

    /**
     * Create new record
     */
    public static function createRecord($data)
    {
        return DB::connection('simmutu')
            ->table('mutu.au_auditext')
            ->insertGetId($data, 'idauditext');
    }

    /**
     * Update record
     */
    public static function updateRecord($id, $data)
    {
        return DB::connection('simmutu')
            ->table('mutu.au_auditext')
            ->where('idauditext', $id)
            ->update($data);
    }

    /**
     * Delete record and associated file
     */
    public static function deleteRecord($id)
    {
        // Get record to delete file
        $record = self::getById($id);

        if ($record) {
            // Delete file if exists
            if (!empty($record->fileauditext)) {
                $filePath = 'fileauditext/' . $record->fileauditext;
                if (Storage::disk('public')->exists($filePath)) {
                    Storage::disk('public')->delete($filePath);
                }
            }

            // Delete record
            return DB::connection('simmutu')
                ->table('mutu.au_auditext')
                ->where('idauditext', $id)
                ->delete();
        }

        return false;
    }

    /**
     * Get filter columns
     */
    public static function getFilterColumns()
    {
        return [
            ['value' => 'lembaga', 'label' => 'Lembaga'],
            ['value' => 'tglakhir', 'label' => 'Tanggal Audit'],
            ['value' => 'opini', 'label' => 'Opini'],
            ['value' => 'keterangan', 'label' => 'Keterangan'],
        ];
    }
}


