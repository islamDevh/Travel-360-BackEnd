<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PoiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'name'           => $this->name,
            'image'          => $this->getFirstMediaUrl('image') ?: null,
            'lat'            => $this->lat,
            'lng'            => $this->lng,
            'rating'         => $this->rating,
            'poi_categories' => $this->poiCategories,
            'distance'       => $this->distance ?? null,
        ];
    }
}
