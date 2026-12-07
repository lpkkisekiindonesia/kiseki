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
        if (!Schema::hasTable('lokers')) {
            Schema::create('lokers', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('company')->nullable();
                $table->string('location')->nullable();
                $table->string('type')->default('Full-time');
                $table->string('salary')->nullable();
                $table->text('description');
                $table->text('requirements')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lokers');
    }
};
