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
        Schema::connection('simmutu')->create('mutu.borang_mapping_columns', function (Blueprint $table) {
            $table->id();

            // Foreign keys ke borang_mapping
            $table->string('kodebanpt', 7);
            $table->string('nobutir', 10);
            $table->integer('column_number')->comment('Nomor kolom 1-20');

            // Column Configuration
            $table->string('label', 100)->comment('Label kolom (Nama Dosen, NIDN, dll)');
            $table->enum('column_type', ['TB', 'TA', 'RB', 'IT', 'NA'])->comment('TB=Text Box, TA=Text Area, RB=Radio Button, IT=Input Table, NA=No Answer');
            $table->char('is_pulled', 1)->default('N')->comment('Y jika tarik dari query result, N jika manual input');

            // Untuk PULL type (RB & IT)
            $table->string('source_column', 100)->nullable()->comment('Mapping dari query result ke kolom ini');

            // Untuk RB & IT manual options
            $table->json('options')->nullable()->comment('Pilihan untuk RB manual atau IT header. Format: ["S1","S2","S3"]');

            // Metadata
            $table->char('is_active', 1)->default('Y');
            $table->timestamps();

            // Indexes & Constraints
            $table->unique(['kodebanpt', 'nobutir', 'column_number']);
            $table->foreign(['kodebanpt', 'nobutir'])
                ->references(['kodebanpt', 'nobutir'])
                ->on('mutu.borang_mapping')
                ->onDelete('cascade');
            $table->index(['kodebanpt', 'nobutir']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('simmutu')->dropIfExists('mutu.borang_mapping_columns');
    }
};

