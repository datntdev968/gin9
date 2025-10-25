<?php

namespace App\Http\Resources\Attribute;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttributeResource extends JsonResource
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
                'badge' => $this->is_filterable ? 'blue' : 'red',
                'values' => $this->whenLoaded('values', function () {
                    return $this->values()->orderByDesc('created_at')->get()->map(fn($item) => [
                        'id' => $item->id,
                        'value' => $item->value,
                    ]);
                }),


                // 'values' => $this->whenLoaded(
                //     'values',
                //     fn() =>
                //     $this->values
                //         ->sortBy('sort_order')
                //         ->values() // reset key
                //         ->map(fn($item, $index) => [
                //             'id' => $item->id,
                //             'value' => $item->value,
                //             'is_default' => $item->is_default,
                //             'sort_order' => $item->sort_order,
                //         ])
                // ),

                'total_values' => $this->whenLoaded('values', fn() => $this->values->count()),
            ]
        );
    }
}
