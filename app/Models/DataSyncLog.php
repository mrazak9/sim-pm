<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataSyncLog extends Model
{
    protected $table = 'data_sync_logs';

    public $timestamps = false;

    protected $fillable = [
        'pengisian_butir_id',
        'data_source_type',
        'sync_at',
        'synced_by',
        'records_fetched',
        'records_inserted',
        'records_updated',
        'records_unchanged',
        'status',
        'error_message',
        'metadata',
        'created_at',
    ];

    protected $casts = [
        'sync_at' => 'datetime',
        'created_at' => 'datetime',
        'metadata' => 'array',
        'records_fetched' => 'integer',
        'records_inserted' => 'integer',
        'records_updated' => 'integer',
        'records_unchanged' => 'integer',
    ];

    /**
     * Relationships
     */
    public function pengisianButir(): BelongsTo
    {
        return $this->belongsTo(PengisianButir::class);
    }

    public function syncedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'synced_by');
    }
}
