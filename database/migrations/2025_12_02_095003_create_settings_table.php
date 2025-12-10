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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique()->comment('Setting key (e.g., app_name, logo, favicon)');
            $table->text('value')->nullable()->comment('Setting value');
            $table->string('type')->default('text')->comment('Data type: text, image, file, boolean, json');
            $table->string('group')->default('general')->comment('Setting group: general, appearance, email, etc');
            $table->text('description')->nullable()->comment('Setting description');
            $table->boolean('is_public')->default(false)->comment('Can be accessed without authentication');
            $table->timestamps();

            $table->index('key');
            $table->index('group');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
