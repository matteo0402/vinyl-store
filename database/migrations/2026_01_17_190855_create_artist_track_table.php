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
        Schema::create('artist_track', function (Blueprint $table) {
            $table->foreignUuid('track_id')->constrained('tracks', 'track_id')->cascadeOnDelete();
            $table->foreignUuid('artist_id')->constrained('artists', 'artist_id')->cascadeOnDelete();

            $table->enum('role', ['feature', 'producer']);

            $table->primary(['track_id', 'artist_id', 'role']);

            // extra indexes for common queries
            $table->index('artist_id');
            $table->index(['track_id', 'role']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('artist_track');
    }
};
