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
        Schema::table('lokers', function (Blueprint $table) {
            if (!Schema::hasColumn('lokers', 'title_ja')) {
                $table->string('title_ja')->nullable()->after('title');
            }
            if (!Schema::hasColumn('lokers', 'location_ja')) {
                $table->string('location_ja')->nullable()->after('location');
            }
            if (!Schema::hasColumn('lokers', 'description_ja')) {
                $table->text('description_ja')->nullable()->after('description');
            }
            if (!Schema::hasColumn('lokers', 'requirements_ja')) {
                $table->text('requirements_ja')->nullable()->after('requirements');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lokers', function (Blueprint $table) {
            $cols = array_filter(['title_ja', 'location_ja', 'description_ja', 'requirements_ja'], fn($c) => Schema::hasColumn('lokers', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};

