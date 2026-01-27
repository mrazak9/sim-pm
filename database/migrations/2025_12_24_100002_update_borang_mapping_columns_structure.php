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
        // Drop tipejwbn from borang_mapping
        Schema::connection('simmutu')->table('mutu.borang_mapping', function (Blueprint $table) {
            $table->dropColumn('tipejwbn');
        });

        // Add is_pulled to borang_mapping_columns
        Schema::connection('simmutu')->table('mutu.borang_mapping_columns', function (Blueprint $table) {
            $table->char('is_pulled', 1)->default('N')->after('column_type')
                ->comment('Y jika tarik dari query result, N jika manual input');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add back tipejwbn to borang_mapping
        Schema::connection('simmutu')->table('mutu.borang_mapping', function (Blueprint $table) {
            $table->char('tipejwbn', 2)->after('nobutir')
                ->comment('TB=Text Box, TA=Text Area, RB=Radio Button, IT=Input Table, NA=No Answer');
        });

        // Drop is_pulled from borang_mapping_columns
        Schema::connection('simmutu')->table('mutu.borang_mapping_columns', function (Blueprint $table) {
            $table->dropColumn('is_pulled');
        });
    }
};

