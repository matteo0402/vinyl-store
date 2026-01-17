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
        Schema::create('vinyls', function (Blueprint $table) {
            $table->uuid('vinyl_id')->primary();

            $table->foreignUuid('artist_id')->constrained('artists', 'artist_id')->cascadeOnDelete();
            $table->foreignUuid('label_id')->constrained('labels', 'label_id')->cascadeOnDelete();

            $table->string('title');
            $table->text('description');
            $table->string('image_url')->nullable();
            $table->string('slug')->unique();

            // Physical info
            $table->unsignedTinyInteger('vinyl_count')->default(1); // number of records included
            $table->enum('speed', ['33', '45', '78']);
            $table->enum('size', ['7', '10', '12']);
            $table->string('condition');

            // Pricing
            $table->decimal('price', 10, 2);

            // Release / edition info
            $table->year('release_year')->nullable();
            $table->string('catalog_number')->nullable();
            $table->string('country')->nullable();

            $table->unsignedInteger('stock')->default(0);

            $table->json('extras')->nullable();

            // indexes
            $table->index('artist_id');
            $table->index('label_id');
            $table->index(['size', 'speed']);
            $table->index('price');
            $table->index('stock');

            $table->timestamps();
        });

        DB::statement('ALTER TABLE vinyls ADD FULLTEXT fulltext_title(title)');

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vinyls');
    }
};
