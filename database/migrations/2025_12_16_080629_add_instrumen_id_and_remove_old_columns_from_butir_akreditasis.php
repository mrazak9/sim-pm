<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('butir_akreditasis', function (Blueprint $table) {
            // Step 1: Add instrumen_id column (nullable initially)
            $table->foreignId('instrumen_id')
                ->nullable()
                ->after('id')
                ->constrained('instrumen_akreditasis')
                ->onDelete('cascade');

            $table->index('instrumen_id');
        });

        // Step 2: Populate instrumen_id from existing data
        // Map string 'instrumen' to instrumen_id
        // This assumes instrumen_akreditasis table has records with matching kode
        DB::statement("
            UPDATE butir_akreditasis ba
            SET instrumen_id = ia.id
            FROM instrumen_akreditasis ia
            WHERE ba.instrumen = ia.kode
        ");

        Schema::table('butir_akreditasis', function (Blueprint $table) {
            // Step 3: Drop old columns that are no longer needed
            // periode_akreditasi_id moved to pivot table (periode_butirs)
            // template_id no longer needed (butir are now reusable templates)

            if (Schema::hasColumn('butir_akreditasis', 'periode_akreditasi_id')) {
                $table->dropForeign(['periode_akreditasi_id']);
                $table->dropIndex(['periode_akreditasi_id']);
                $table->dropColumn('periode_akreditasi_id');
            }

            if (Schema::hasColumn('butir_akreditasis', 'template_id')) {
                $table->dropForeign(['template_id']);
                $table->dropColumn('template_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('butir_akreditasis', function (Blueprint $table) {
            // Restore old columns
            $table->foreignId('periode_akreditasi_id')
                ->nullable()
                ->after('instrumen')
                ->constrained('periode_akreditasis')
                ->onDelete('cascade');

            $table->foreignId('template_id')
                ->nullable()
                ->after('periode_akreditasi_id')
                ->constrained('butir_akreditasis')
                ->onDelete('set null');

            $table->index('periode_akreditasi_id');

            // Drop instrumen_id
            $table->dropForeign(['instrumen_id']);
            $table->dropIndex(['instrumen_id']);
            $table->dropColumn('instrumen_id');
        });
    }
};
