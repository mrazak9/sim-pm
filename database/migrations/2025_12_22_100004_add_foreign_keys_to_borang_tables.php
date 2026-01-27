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
        // Add foreign key constraints untuk borang_data
        Schema::connection('simmutu')->table('mutu.borang_data', function (Blueprint $table) {
            // Foreign key ke borang_mapping
            $table->foreign(['kodebanpt', 'nobutir'])
                ->references(['kodebanpt', 'nobutir'])
                ->on('mutu.borang_mapping')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('simmutu')->table('mutu.borang_data', function (Blueprint $table) {
            $table->dropForeign(['kodebanpt', 'nobutir']);
        });
    }
};

