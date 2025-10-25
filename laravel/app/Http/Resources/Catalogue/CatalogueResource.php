<?php

namespace App\Http\Resources\Catalogue;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CatalogueResource extends JsonResource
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
                'image' => showImage($this->image),
                'position' => !empty($this->position) ? $this->position : '-',
                'created_at' => $this->created_at->format('d/m/Y'),
                'parent' => $this->parent ? $this->parent->name : str_repeat('-', 9)
            ]
        );
    }
}
