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
        Schema::connection('legacy')->create('mutu.au_periodeauditiso', function (Blueprint $table) {
            $table->string('periodeauditiso', 7)->primary();
            $table->string('namaperiode', 100)->nullable();
            $table->date('tglawal')->nullable();
            $table->date('tglakhir')->nullable();
            $table->string('status', 20)->nullable();
            $table->string('t_ipaddress', 30)->nullable();
            $table->string('t_updatetime', 30)->nullable();
            $table->string('t_username', 30)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('legacy')->dropIfExists('mutu.au_periodeauditiso');
    }
};
