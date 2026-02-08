<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('destination_highlights');
    }

    public function down(): void
    {
        Schema::create('destination_highlights', function ($table) {
            $table->id();
            $table->unsignedBigInteger('destination_id');
            $table->string('highlight', 255);
            $table->timestamps();
        });
    }
};
