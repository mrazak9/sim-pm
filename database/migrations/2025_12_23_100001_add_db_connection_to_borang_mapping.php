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
            $table->string('db_connection', 50)->default('simmutu')->after('source_table')->comment('Database connection name (simmutu, siakad, mutu, gate, akademik, sdm)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('simmutu')->table('mutu.borang_mapping', function (Blueprint $table) {
            $table->dropColumn('db_connection');
        });
    }
};


