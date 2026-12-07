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
        Schema::table('galleries', function (Blueprint $table) {
            if (!Schema::hasColumn('galleries', 'description')) {
                $table->text('description')->nullable();
            }
            if (!Schema::hasColumn('galleries', 'description_ja')) {
                $table->text('description_ja')->nullable();
            }
            if (!Schema::hasColumn('galleries', 'images')) {
                $table->longText('images')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            $table->dropColumn(['description', 'description_ja', 'images']);
        });
    }
};
