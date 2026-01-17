<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrackResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->track_id,
            'title' => $this->title,
            'side' => $this->side,
            'position' => $this->position,
            'duration_seconds' => $this->duration_seconds,
            'artist' => ArtistResource::collection($this->whenLoaded('artists')),
        ];
    }
}
