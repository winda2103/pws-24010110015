<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DistrictResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'city_id' => $this->city_id,
            'code' => $this->code,
            'name' => $this->name,
            'city' => $this->whenLoaded('city', function () {
                return [
                    'id' => $this->city->id,
                    'code' => $this->city->code,
                    'name' => $this->city->name,
                ];
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}