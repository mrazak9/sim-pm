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
        // Try to drop the old constraint if it exists
        try {
            DB::statement('ALTER TABLE butir_akreditasis DROP CONSTRAINT IF EXISTS butir_kode_instrumen_periode_unique');
        } catch (\Exception $e) {
            // Constraint might not exist, continue anyway
        }

        // Check if the new constraint already exists
        $constraintExists = DB::select("
            SELECT constraint_name 
            FROM information_schema.table_constraints 
            WHERE table_name = 'butir_akreditasis' 
            AND constraint_name = 'butir_kode_instrumen_unique'
        ");

        if (empty($constraintExists)) {
            Schema::table('butir_akreditasis', function (Blueprint $table) {
                // Add new composite unique constraint on kode and instrumen only
                $table->unique(['kode', 'instrumen'], 'butir_kode_instrumen_unique');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('butir_akreditasis', function (Blueprint $table) {
            // Drop the new constraint
            $table->dropUnique('butir_kode_instrumen_unique');

            // Note: We cannot restore the old constraint with periode_akreditasi_id
            // because that column no longer exists
            // Just restore simple unique on kode
            $table->unique('kode');
        });
    }
};
