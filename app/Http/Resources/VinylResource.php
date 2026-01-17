<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VinylResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->vinyl_id,
            'title' => $this->title,
            'description' => $this->description,
            'image_url' => $this->image_url,
            'slug' => $this->slug,
            'vinyl_count' => $this->vinyl_count,
            'speed' => $this->speed,
            'size' => $this->size,
            'condition' => $this->condition,
            'price' => $this->price,
            'release_year' => $this->release_year,
            'catalog_number' => $this->catalog_number,
            'country' => $this->country,
            'stock' => $this->stock,
            'extras' => $this->extras,
            'tracks' => new TrackCollection($this->whenLoaded('tracks')),
            'artist' => new ArtistResource($this->whenLoaded('artist')),
            'label' => new LabelResource($this->whenLoaded('label')),
            'tags' => TagResource::collection($this->whenLoaded('tags')),
        ];
    }
}
