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
        Schema::create('service_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('value'); // 'guides', 'agencies', etc.
            $table->string('icon')->nullable(); // Font Awesome icon class
            $table->string('color')->default('#87CEEB'); // Icon color
            $table->string('bg_color')->default('#EBF8FF'); // Background color
            $table->text('description')->nullable();
            $table->integer('order_no')->default(0);
            $table->tinyInteger('is_active')->default(1)->comment('1=active,0=inactive');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_types');
    }
};
