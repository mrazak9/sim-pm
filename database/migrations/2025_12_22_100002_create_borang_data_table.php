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
        Schema::connection('simmutu')->create('mutu.borang_data', function (Blueprint $table) {
            $table->id();

            // Foreign keys ke tabel existing
            $table->string('periodebanpt', 10)->comment('Periode akreditasi (FK)');
            $table->string('kodeunit', 10)->comment('Kode unit kerja (FK)');
            $table->string('kodebanpt', 7)->comment('Kode edisi borang (FK)');
            $table->string('nobutir', 10)->comment('Nomor butir (FK)');

            // Kolom data (c1-c20) - FLAT structure
            $table->text('c1')->nullable();
            $table->text('c2')->nullable();
            $table->text('c3')->nullable();
            $table->text('c4')->nullable();
            $table->text('c5')->nullable();
            $table->text('c6')->nullable();
            $table->text('c7')->nullable();
            $table->text('c8')->nullable();
            $table->text('c9')->nullable();
            $table->text('c10')->nullable();
            $table->text('c11')->nullable();
            $table->text('c12')->nullable();
            $table->text('c13')->nullable();
            $table->text('c14')->nullable();
            $table->text('c15')->nullable();
            $table->text('c16')->nullable();
            $table->text('c17')->nullable();
            $table->text('c18')->nullable();
            $table->text('c19')->nullable();
            $table->text('c20')->nullable();

            // Metadata
            $table->timestamp('t_pulltime')->nullable()->comment('Timestamp kapan data ditarik dari eksternal');
            $table->string('pulled_from', 100)->nullable()->comment('Sumber data yang ditarik');
            $table->text('notes')->nullable()->comment('Catatan/keterangan');

            // Audit trail
            $table->string('created_by', 50)->nullable();
            $table->string('updated_by', 50)->nullable();
            $table->timestamps();

            // Indexes
            $table->index(['periodebanpt', 'kodeunit']);
            $table->index(['kodebanpt', 'nobutir']);
            $table->index('periodebanpt');
            $table->index('kodeunit');

            // Unique constraint - satu data per butir per unit per periode
            $table->unique(['periodebanpt', 'kodeunit', 'kodebanpt', 'nobutir']);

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
        Schema::connection('simmutu')->dropIfExists('mutu.borang_data');
    }
};

