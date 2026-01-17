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
        Schema::create('tag_vinyl', function (Blueprint $table) {
            $table->uuid('vinyl_id');
            $table->uuid('tag_id');

            $table->primary(['vinyl_id', 'tag_id']);

            $table->foreign('vinyl_id')->references('vinyl_id')->on('vinyls')->cascadeOnDelete();
            $table->foreign('tag_id')->references('tag_id')->on('tags')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tag_vinyl');
    }
};
