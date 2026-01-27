<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BorangSyncLogOld extends Model
{
    use HasFactory;

    protected $connection = 'simmutu';
    protected $table = 'borang_sync_log_old';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'periodebanpt',
        'kodeunit',
        'kodebanpt',
        'nobutir',
        'sync_type',
        'source_table',
        'status',
        'total_records',
        'synced_records',
        'failed_records',
        'skipped_records',
        'error_message',
        'error_details',
        'duration_seconds',
        'query_executed',
        'triggered_by',
        'triggered_from',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'total_records' => 'integer',
        'synced_records' => 'integer',
        'failed_records' => 'integer',
        'skipped_records' => 'integer',
        'duration_seconds' => 'integer',
    ];

    /**
     * Get sync status label
     */
    public function getStatusLabel(): string
    {
        $labels = [
            'pending' => 'Pending',
            'running' => 'Running',
            'success' => 'Success',
            'failed' => 'Failed',
        ];
        return $labels[$this->status] ?? $this->status;
    }

    /**
     * Get sync type label
     */
    public function getSyncTypeLabel(): string
    {
        $labels = [
            'pull' => 'Pull Data',
            'push' => 'Push Data',
            'copy' => 'Copy Data',
            'delete' => 'Delete Data',
            'sync' => 'Sync Data',
        ];
        return $labels[$this->sync_type] ?? $this->sync_type;
    }

    /**
     * Check if sync was successful
     */
    public function isSuccessful(): bool
    {
        return $this->status === 'success' && $this->failed_records === 0;
    }

    /**
     * Check if sync has errors
     */
    public function hasErrors(): bool
    {
        return $this->failed_records > 0 || $this->status === 'failed';
    }

    /**
     * Get success rate percentage
     */
    public function getSuccessRate(): float
    {
        if ($this->total_records === 0) {
            return 0;
        }
        return round(($this->synced_records / $this->total_records) * 100, 2);
    }

    /**
     * Get formatted duration
     */
    public function getFormattedDuration(): string
    {
        if (!$this->duration_seconds) {
            return 'N/A';
        }

        if ($this->duration_seconds < 60) {
            return "{$this->duration_seconds}s";
        }

        $minutes = floor($this->duration_seconds / 60);
        $seconds = $this->duration_seconds % 60;
        return "{$minutes}m {$seconds}s";
    }

    /**
     * Mark sync as started
     */
    public function markAsStarted(): self
    {
        $this->status = 'running';
        $this->started_at = now();
        return $this;
    }

    /**
     * Mark sync as completed
     */
    public function markAsCompleted(): self
    {
        $this->status = $this->failed_records > 0 ? 'failed' : 'success';
        $this->completed_at = now();

        if ($this->started_at) {
            $this->duration_seconds = $this->started_at->diffInSeconds($this->completed_at);
        }

        return $this;
    }

    /**
     * Mark sync as failed
     */
    public function markAsFailed(string $errorMessage, ?string $errorDetails = null): self
    {
        $this->status = 'failed';
        $this->error_message = $errorMessage;
        $this->error_details = $errorDetails;
        $this->completed_at = now();

        if ($this->started_at) {
            $this->duration_seconds = $this->started_at->diffInSeconds($this->completed_at);
        }

        return $this;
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
        return $query->whereNotNull('kodeunit')
            ->where('kodeunit', $kodeunit);
    }

    public function scopeByEdition($query, string $kodebanpt)
    {
        return $query->whereNotNull('kodebanpt')
            ->where('kodebanpt', $kodebanpt);
    }

    public function scopeByButir($query, string $nobutir)
    {
        return $query->whereNotNull('nobutir')
            ->where('nobutir', $nobutir);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeBySyncType($query, string $syncType)
    {
        return $query->where('sync_type', $syncType);
    }

    public function scopeSuccessful($query)
    {
        return $query->where('status', 'success')
            ->where('failed_records', 0);
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed')
            ->orWhere('failed_records', '>', 0);
    }

    public function scopeRecent($query, int $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    /**
     * Get latest sync log for periode and unit
     */
    public static function getLatestSync(string $periodebanpt, string $kodeunit = null, string $kodebanpt = null): ?self
    {
        $query = static::where('periodebanpt', $periodebanpt);

        if ($kodeunit) {
            $query->where('kodeunit', $kodeunit);
        }

        if ($kodebanpt) {
            $query->where('kodebanpt', $kodebanpt);
        }

        return $query->orderBy('created_at', 'desc')->first();
    }

    /**
     * Get sync logs for periode and unit
     */
    public static function getSyncLogs(string $periodebanpt, string $kodeunit = null, int $limit = 50)
    {
        $query = static::where('periodebanpt', $periodebanpt);

        if ($kodeunit) {
            $query->where('kodeunit', $kodeunit);
        }

        return $query->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get sync statistics for periode
     */
    public static function getSyncStatistics(string $periodebanpt)
    {
        return static::where('periodebanpt', $periodebanpt)
            ->selectRaw('
                COUNT(*) as total_syncs,
                SUM(CASE WHEN status = "success" THEN 1 ELSE 0 END) as successful_syncs,
                SUM(CASE WHEN status = "failed" THEN 1 ELSE 0 END) as failed_syncs,
                SUM(total_records) as total_records_synced,
                SUM(synced_records) as total_records_successful,
                SUM(failed_records) as total_records_failed,
                AVG(duration_seconds) as avg_duration
            ')
            ->first();
    }

    /**
     * Get available sync types
     */
    public static function getAvailableSyncTypes(): array
    {
        return [
            'pull' => 'Pull Data',
            'push' => 'Push Data',
            'copy' => 'Copy Data',
            'delete' => 'Delete Data',
            'sync' => 'Sync Data',
        ];
    }

    /**
     * Get available statuses
     */
    public static function getAvailableStatuses(): array
    {
        return [
            'pending' => 'Pending',
            'running' => 'Running',
            'success' => 'Success',
            'failed' => 'Failed',
        ];
    }
}

