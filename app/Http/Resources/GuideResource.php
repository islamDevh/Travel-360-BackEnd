<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GuideResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'full_name'         => $this->user?->full_name,
            'image'             => $this->getFirstMediaUrl('image') ?: null,
            'phone'             => $this->phone,
            'experience'        => $this->experience,
            'years_experience'  => $this->years_experience,
            'langs'             => $this->langs,
            'country'           => $this->country,
            'area'              => $this->area,
        ];
    }
}
