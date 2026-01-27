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
        Schema::connection('simmutu')->create('mutu.borang_mapping', function (Blueprint $table) {
            $table->id();

            // Foreign keys ke tabel existing
            $table->string('kodebanpt', 7)->comment('Kode edisi borang (3A, 3B, 2025, dll)');
            $table->string('nobutir', 10)->comment('Nomor butir (1, 1.a, 1.a.1, dll)');

            // Untuk tarik data
            $table->text('source_query')->nullable()->comment('Query SQL untuk tarik data dari database eksternal');
            $table->string('source_table', 100)->nullable()->comment('Tabel sumber data');
            $table->char('is_complex', 1)->default('N')->comment('Y jika query kompleks (JOIN multiple tabel)');
            $table->string('db_connection', 50)->default('simmutu')->comment('Database connection name (simmutu, siakad, mutu, gate, akademik, sdm)');

            // Metadata
            $table->text('description')->nullable();
            $table->char('is_active', 1)->default('Y');

            // Timestamps
            $table->timestamps();

            // Indexes
            $table->index(['kodebanpt', 'nobutir']);
            $table->index('is_active');

            // Unique constraint
            $table->unique(['kodebanpt', 'nobutir']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('simmutu')->dropIfExists('mutu.borang_mapping');
    }
};

