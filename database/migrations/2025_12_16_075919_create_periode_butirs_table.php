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
        Schema::create('periode_butirs', function (Blueprint $table) {
            $table->id();

            // Foreign keys
            $table->foreignId('periode_akreditasi_id')
                ->constrained('periode_akreditasis')
                ->onDelete('cascade');

            $table->foreignId('butir_akreditasi_id')
                ->constrained('butir_akreditasis')
                ->onDelete('cascade');

            // Pivot attributes
            $table->integer('urutan')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Unique constraint: one butir can only be added once per periode
            $table->unique(['periode_akreditasi_id', 'butir_akreditasi_id'], 'periode_butir_unique');

            // Indexes for performance
            $table->index('periode_akreditasi_id');
            $table->index('butir_akreditasi_id');
            $table->index('is_active');
            $table->index(['periode_akreditasi_id', 'urutan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periode_butirs');
    }
};
