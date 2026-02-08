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
        Schema::create('cta_section_indicators', function (Blueprint $table) {
            $table->id();
            $table->string('icon'); // Font Awesome icon class (e.g., 'fa-shield-check')
            $table->string('text'); // Display text (e.g., 'Verified Guides')
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cta_section_indicators');
    }
};
