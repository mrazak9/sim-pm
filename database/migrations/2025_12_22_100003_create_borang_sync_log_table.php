<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('simmutu')->create('mutu.borang_sync_log', function (Blueprint $table) {
            $table->id();

            // Sync context
            $table->string('periodebanpt', 10)->comment('Periode akreditasi');
            $table->string('kodeunit', 10)->nullable()->comment('Kode unit kerja (null = all units)');
            $table->string('kodebanpt', 7)->nullable()->comment('Kode edisi borang (null = all editions)');
            $table->string('nobutir', 10)->nullable()->comment('Nomor butir (null = all butirs)');

            // Sync details
            $table->string('sync_type', 50)->comment('pull, push, copy, delete, etc');
            $table->string('source_table', 100)->nullable()->comment('Tabel sumber data');
            $table->string('status', 20)->default('pending')->comment('pending, running, success, failed');

            // Statistics
            $table->integer('total_records')->default(0);
            $table->integer('synced_records')->default(0);
            $table->integer('failed_records')->default(0);
            $table->integer('skipped_records')->default(0);

            // Error handling
            $table->text('error_message')->nullable();
            $table->text('error_details')->nullable();

            // Performance
            $table->integer('duration_seconds')->nullable()->comment('Durasi sinkronisasi dalam detik');
            $table->text('query_executed')->nullable()->comment('Query yang dijalankan');

            // Audit trail
            $table->string('triggered_by', 50)->nullable()->comment('User atau system yang trigger sync');
            $table->string('triggered_from', 100)->nullable()->comment('Dari mana sync di-trigger (API, CLI, UI)');

            // Timestamps
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            // Indexes
            $table->index(['periodebanpt', 'kodeunit']);
            $table->index('status');
            $table->index('sync_type');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('simmutu')->dropIfExists('mutu.borang_sync_log');
    }
};

