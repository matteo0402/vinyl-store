<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class TrackCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        $totalSeconds = $this->collection->sum('duration_seconds');

        return [
            'data' => TrackResource::collection($this->collection),
            'meta' => [
                'total_tracks' => $this->collection->count(),
                'total_duration_seconds' => $totalSeconds,
            ],
        ];
    }
}
