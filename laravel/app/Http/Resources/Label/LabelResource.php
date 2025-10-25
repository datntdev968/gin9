<?php

namespace App\Http\Resources\Label;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LabelResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return array_merge(
            parent::toArray($request),
            [
                'created_at' => $this->created_at->format('d/m/Y'),
                'icon' => showImage($this->icon)
            ]
        );
    }
}
