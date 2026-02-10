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
        Schema::create('hero_alternatives_features', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hero_alternative_setting_id')->constrained('hero_alternative_settings')->onDelete('cascade');
            $table->string('title');
            $table->string('subtitle');
            $table->string('icon')->default('fa-star');
            $table->string('color')->default('skyblue'); // skyblue, coral, green, purple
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
        Schema::dropIfExists('hero_alternatives_features');
    }
};
