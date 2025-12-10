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
        Schema::connection('legacy')->create('mutu.au_penugasaniso', function (Blueprint $table) {
            $table->string('periodeauditiso', 7)->primary();
            $table->string('nosk', 30)->nullable();
            $table->string('perihal', 255)->nullable();
            $table->date('tglsktgs')->nullable();
            $table->integer('pemberitugas');
            $table->string('temaaudit', 100)->nullable();
            $table->string('lingkup', 100)->nullable();
            $table->date('tglawalrapat')->nullable();
            $table->date('tglakhirrapat')->nullable();
            $table->string('fileskiso', 100)->nullable();
            $table->string('t_ipaddress', 30)->nullable();
            $table->string('t_updatetime', 30)->nullable();
            $table->string('t_username', 30)->nullable();
            $table->string('namapemberitugas', 100)->nullable();

            $table->foreign('periodeauditiso')
                ->references('periodeauditiso')
                ->on('mutu.au_periodeauditiso')
                ->onDelete('restrict')
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('legacy')->dropIfExists('mutu.au_penugasaniso');
    }
};
