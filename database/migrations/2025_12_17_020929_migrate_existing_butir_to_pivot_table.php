<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This migration populates the periode_butirs pivot table with existing
     * butir-periode relationships from pengisian_butirs table.
     */
    public function up(): void
    {
        // Get all unique periode-butir combinations from pengisian_butirs
        $pengisianList = DB::table('pengisian_butirs')
            ->select('periode_akreditasi_id', 'butir_akreditasi_id')
            ->whereNull('deleted_at')
            ->distinct()
            ->get();

        echo "Migrating " . $pengisianList->count() . " butir-periode relationships to pivot table...\n";

        $inserted = 0;
        $skipped = 0;

        foreach ($pengisianList as $pengisian) {
            $periodeId = $pengisian->periode_akreditasi_id;
            $butirId = $pengisian->butir_akreditasi_id;

            // Check if already exists in pivot
            $exists = DB::table('periode_butirs')
                ->where('periode_akreditasi_id', $periodeId)
                ->where('butir_akreditasi_id', $butirId)
                ->exists();

            if ($exists) {
                $skipped++;
                continue;
            }

            // Verify butir exists
            $butirExists = DB::table('butir_akreditasis')
                ->where('id', $butirId)
                ->whereNull('deleted_at')
                ->exists();

            if (!$butirExists) {
                echo "  Warning: Butir {$butirId} not found, skipping...\n";
                $skipped++;
                continue;
            }

            // Get max urutan for this periode
            $maxUrutan = DB::table('periode_butirs')
                ->where('periode_akreditasi_id', $periodeId)
                ->max('urutan');

            $urutan = ($maxUrutan ?? 0) + 1;

            // Insert into pivot
            DB::table('periode_butirs')->insert([
                'periode_akreditasi_id' => $periodeId,
                'butir_akreditasi_id' => $butirId,
                'urutan' => $urutan,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $inserted++;
        }

        echo "Migration completed: {$inserted} inserted, {$skipped} skipped\n";
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // We don't want to delete the pivot data on rollback
        // as it might have been created through other means
        echo "Rollback: Keeping periode_butirs data intact\n";
    }
};
