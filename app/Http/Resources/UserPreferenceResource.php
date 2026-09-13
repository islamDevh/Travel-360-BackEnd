<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserPreferenceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'lang_ids'           => $this->lang_ids ?? [],
            'budget'             => $this->budget,
            'transportation_ids' => $this->transportation_ids ?? [],
        ];
    }
}
