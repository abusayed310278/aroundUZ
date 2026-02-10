<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('destinations', function (Blueprint $table) {
            // ✅ make tours_count nullable (it is currently NOT NULL DEFAULT 0)
            $table->integer('tours_count')->nullable()->default(null)->change();

            // ✅ add agencies_count (same style as guides_count)
            if (!Schema::hasColumn('destinations', 'agencies_count')) {
                $table->integer('agencies_count')->notNullable()->default(0)->after('guides_count');
            }

            // ✅ add featured flag (if not exists)
            if (!Schema::hasColumn('destinations', 'featured')) {
                $table->boolean('featured')->default(false)->after('tours_count');
            }
        });
    }

    public function down(): void
    {
        Schema::table('destinations', function (Blueprint $table) {
            // revert featured + agencies_count
            if (Schema::hasColumn('destinations', 'featured')) {
                $table->dropColumn('featured');
            }
            if (Schema::hasColumn('destinations', 'agencies_count')) {
                $table->dropColumn('agencies_count');
            }

            // revert tours_count back to NOT NULL DEFAULT 0
            $table->integer('tours_count')->notNullable()->default(0)->change();
        });
    }
};
