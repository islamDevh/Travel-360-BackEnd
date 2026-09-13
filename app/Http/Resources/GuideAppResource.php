<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GuideAppResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                     => $this->id,
            'user_id'                => $this->user_id,
            'phone'                  => $this->phone,
            'address'                => $this->address,
            'image'                  => $this->getFirstMediaUrl('image') ?: null,
            'experience'             => $this->experience,
            'years_experience'       => $this->years_experience,
            'cv'                     => $this->getFirstMediaUrl('cv') ?: null,
            'langs'                  => $this->langs,
            'car_type'               => $this->car_type,
            'driving_license'        => $this->getFirstMediaUrl('driving_license') ?: null,
            'driving_license_expiry' => $this->driving_license_expiry?->format('Y-m-d'),
            'car_number'             => $this->car_number,
            'country'                => $this->country,
            'area'                   => $this->area,
            'status'                 => $this->status,
            'comment'                => $this->comment,
            'created_at'             => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
