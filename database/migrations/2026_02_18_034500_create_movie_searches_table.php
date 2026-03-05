<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Stores user search activity so queries can be tracked in MySQL.
        Schema::create('movie_searches', function (Blueprint $table) {
            $table->id();
            $table->string('query', 120);
            $table->string('search_by', 20)->default('any');
            $table->string('year', 4)->nullable();
            $table->string('type', 20)->nullable();
            $table->unsignedInteger('result_count')->default(0);
            $table->timestamps();

            // Speeds up filtering/reporting by mode and recency.
            $table->index(['search_by', 'created_at']);
        });
    }

    public function down(): void
    {
        // Rollback support.
        Schema::dropIfExists('movie_searches');
    }
};
