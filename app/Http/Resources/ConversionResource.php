<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConversionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'integer' => $this->integer,
            'roman' => $this->roman,
            'count' => $this->count,
            'last_converted_at' => $this->last_converted_at,
        ];
    }
}
