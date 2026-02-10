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
        Schema::table('users', function (Blueprint $table) {
            $table->string('firebase_uid')->nullable()->after('phone');

            // Profile completion tracking
            $table->enum('profile_completion_status', [
                'incomplete',
                'profile_filled',
                'pending_approval',
                'approved'
            ])->default('incomplete')->after('status');

            $table->string('cover_image')->nullable()->after('avatar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone_verified_at',
                'firebase_uid',
                'profile_completion_status',
                'cover_image'
            ]);
        });
    }
};
