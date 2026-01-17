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
        Schema::create('tracks', function (Blueprint $table) {
            $table->uuid('track_id')->primary();

            $table->foreignUuid('vinyl_id')->constrained('vinyls', 'vinyl_id')->cascadeOnDelete();

            $table->string('title');
            $table->string('side')->nullable(); // A, B, C, D
            $table->unsignedTinyInteger('position');
            $table->unsignedInteger('duration_seconds')->nullable();

            // indexes
            $table->index('vinyl_id');
            $table->index(['vinyl_id', 'side', 'position']);
            $table->index('title');

            $table->timestamps();
        });

        DB::statement('ALTER TABLE tracks ADD FULLTEXT fulltext_title(title)');

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tracks');
    }
};
