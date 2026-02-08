<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update guides table
        Schema::table('guides', function (Blueprint $table) {
            // Add bio field for guide description
            $table->text('bio')->nullable()->after('description');
        });

        // Update guides status enum to include 'pending'
        DB::statement("ALTER TABLE guides MODIFY COLUMN status ENUM('online', 'busy', 'offline', 'pending') NOT NULL DEFAULT 'pending'");

        // Update agencies table
        Schema::table('agencies', function (Blueprint $table) {
            // Add team_size field
            $table->integer('team_size')->default(1)->after('license_number');
        });

        // Update agencies status enum to include 'pending'
        DB::statement("ALTER TABLE agencies MODIFY COLUMN status ENUM('online', 'busy', 'offline', 'pending') NOT NULL DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guides', function (Blueprint $table) {
            $table->dropColumn('bio');
        });

        DB::statement("ALTER TABLE guides MODIFY COLUMN status ENUM('online', 'busy', 'offline') NOT NULL DEFAULT 'offline'");

        Schema::table('agencies', function (Blueprint $table) {
            $table->dropColumn('team_size');
        });

        DB::statement("ALTER TABLE agencies MODIFY COLUMN status ENUM('online', 'busy', 'offline') NOT NULL DEFAULT 'offline'");
    }
};
