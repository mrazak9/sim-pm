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
        Schema::connection('simmutu')->table('mutu.borang_mapping', function (Blueprint $table) {
            // Drop all c1_label to c20_label columns
            $columns = [];
            for ($i = 1; $i <= 20; $i++) {
                $columns[] = "c{$i}_label";
            }
            $table->dropColumn($columns);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('simmutu')->table('mutu.borang_mapping', function (Blueprint $table) {
            // Add back all c1_label to c20_label columns
            for ($i = 1; $i <= 20; $i++) {
                $table->string("c{$i}_label", 100)->nullable()->after("nobutir");
            }
        });
    }
};

