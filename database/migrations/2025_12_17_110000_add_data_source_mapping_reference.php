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
        // Note: We're storing mapping_id in metadata JSON, not as separate column
        // This migration is just for documentation
        // The actual storage is in butir_akreditasis.metadata.data_source.mapping_id

        // No schema changes needed - we use existing metadata JSONB column
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No schema changes to reverse
    }
};
