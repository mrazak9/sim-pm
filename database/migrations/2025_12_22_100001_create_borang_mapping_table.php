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

            // Tipe jawaban
            $table->char('tipejwbn', 2)->comment('TB=Text Box, RB=Radio Button, IT=Input Table, NA=No Answer');

            // Label untuk kolom c1-c20
            $table->string('c1_label', 100)->nullable();
            $table->string('c2_label', 100)->nullable();
            $table->string('c3_label', 100)->nullable();
            $table->string('c4_label', 100)->nullable();
            $table->string('c5_label', 100)->nullable();
            $table->string('c6_label', 100)->nullable();
            $table->string('c7_label', 100)->nullable();
            $table->string('c8_label', 100)->nullable();
            $table->string('c9_label', 100)->nullable();
            $table->string('c10_label', 100)->nullable();
            $table->string('c11_label', 100)->nullable();
            $table->string('c12_label', 100)->nullable();
            $table->string('c13_label', 100)->nullable();
            $table->string('c14_label', 100)->nullable();
            $table->string('c15_label', 100)->nullable();
            $table->string('c16_label', 100)->nullable();
            $table->string('c17_label', 100)->nullable();
            $table->string('c18_label', 100)->nullable();
            $table->string('c19_label', 100)->nullable();
            $table->string('c20_label', 100)->nullable();

            // Untuk tarik data (INPUT TABLE & RADIO BUTTON)
            $table->text('source_query')->nullable()->comment('Query SQL untuk tarik data dari database eksternal');
            $table->string('source_table', 100)->nullable()->comment('Tabel sumber data');
            $table->char('is_complex', 1)->default('N')->comment('Y jika query kompleks (JOIN multiple tabel)');

            // Metadata
            $table->text('description')->nullable();
            $table->char('is_active', 1)->default('Y');

            // Timestamps
            $table->timestamps();

            // Indexes
            $table->index(['kodebanpt', 'nobutir']);
            $table->index('tipejwbn');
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

