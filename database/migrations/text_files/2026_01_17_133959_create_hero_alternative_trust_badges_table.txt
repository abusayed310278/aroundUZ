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
        Schema::create('hero_alternatives_trust_badges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hero_al_setting_id')
                ->constrained('hero_alternative_settings')
                ->cascadeOnDelete();
            $table->string('text');
            $table->string('icon')->nullable()->default('fa-check-circle');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_alternatives_trust_badges');
    }
};
