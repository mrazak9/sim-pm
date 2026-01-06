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
        Schema::create('data_sync_logs', function (Blueprint $table) {
            $table->id();

            // Foreign keys
            $table->foreignId('pengisian_butir_id')
                ->constrained('pengisian_butirs')
                ->onDelete('cascade');

            $table->foreignId('synced_by')
                ->constrained('users')
                ->onDelete('cascade');

            // Sync information
            $table->string('data_source_type', 50);
            $table->timestamp('sync_at');

            // Statistics
            $table->integer('records_fetched')->default(0);
            $table->integer('records_inserted')->default(0);
            $table->integer('records_updated')->default(0);
            $table->integer('records_unchanged')->default(0);

            // Status and error handling
            $table->string('status', 20)->default('success');
            $table->text('error_message')->nullable();

            // Additional metadata
            $table->jsonb('metadata')->nullable();

            $table->timestamp('created_at')->useCurrent();

            // Indexes for performance
            $table->index('pengisian_butir_id');
            $table->index('data_source_type');
            $table->index('status');
            $table->index('sync_at');
            $table->index(['pengisian_butir_id', 'sync_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_sync_logs');
    }
};
