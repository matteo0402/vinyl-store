<?php

namespace Database\Seeders;

use App\Models\Artist;
use App\Models\Label;
use App\Models\Tag;
use App\Models\Track;
use App\Models\Vinyl;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VinylSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $artists = Artist::all();
        $labels  = Label::all();
        $tags    = Tag::all();

        Vinyl::factory()
            ->count(50)
            ->make()
            ->each(function (Vinyl $vinyl) use ($artists, $labels, $tags) {

                // Attach existing artist + label
                $vinyl->artist_id = $artists->random()->artist_id;
                $vinyl->label_id  = $labels->random()->label_id;
                $vinyl->save();

                // Tracks (A/B sides, ordered)
                $trackCount = rand(6, 12);

                $tracks = Track::factory()
                    ->count($trackCount)
                    ->sequence(fn ($sequence) => [
                        'side' => $sequence->index < ($trackCount / 2) ? 'A' : 'B',
                        'position' => ($sequence->index % ($trackCount / 2)) + 1,
                    ])
                    ->create([
                        'vinyl_id' => $vinyl->vinyl_id,
                    ]);

                $tracks->each(function ($track) use ($artists) {
                    $track->artists()->attach(
                        $artists->random(rand(1,3))->pluck('artist_id')
                    );
                });

                // Attach tags (2–5 per vinyl)
                $vinyl->tags()->attach(
                    $tags->random(rand(2, 5))->pluck('tag_id')
                );
            });
    }
}
