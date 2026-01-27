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
        Schema::create('data_source_mappings', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Nama mapping untuk identifikasi');
            $table->string('type')->comment('Tipe data: mahasiswa, dosen, penelitian, dll');
            $table->string('connection')->comment('Database connection: siakad, gate, simmutu, mutu');
            $table->string('table_name')->comment('Nama tabel di database eksternal');
            $table->json('column_mappings')->comment('Mapping kolom: {local_column: external_column}');
            $table->json('default_filters')->nullable()->comment('Filter default untuk query');
            $table->text('description')->nullable()->comment('Deskripsi mapping');
            $table->boolean('is_active')->default(true)->comment('Status aktif/nonaktif');
            $table->integer('priority')->default(0)->comment('Prioritas jika ada multiple mapping untuk type yang sama');
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['type', 'connection', 'is_active']);
            $table->index('priority');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_source_mappings');
    }
};

