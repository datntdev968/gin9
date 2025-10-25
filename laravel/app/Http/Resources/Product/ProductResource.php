<?php

namespace App\Http\Resources\Product;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class ProductResource extends JsonResource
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
                'brand_name' => $this->whenLoaded('brand', fn() => $this->brand?->name ?? '-----'),
                'weight'    => formatNumber($this->weight),
                'length'    => formatNumber($this->length),
                'width'     => formatNumber($this->width),
                'height'    => formatNumber($this->height),
                'brand'     => $this->whenLoaded('brand'),
                'catalogues' => $this->whenLoaded('catalogues'),
                'tags'      => $this->whenLoaded('tags'),
                'collections'    => $this->whenLoaded('collections'),
                'labels'         => $this->whenLoaded('labels'),

                'attributes' => $this->attributes->map(function ($attr) {
                    if ($attr->attribute_id === null) {
                        return [
                            'id'        => Str::uuid(),
                            'isNew'     => true,
                            'name'      => $attr->name,
                            'isVariant' => (bool) $attr->is_variant,
                            'valuesText' => $attr->values->pluck('value')->join(' | '),
                        ];
                    }

                    return [
                        'id'             => $attr->attribute_id,
                        'isNew'          => false,
                        'name'           => $attr->name, // hoặc $attr->label nếu bạn có cột label
                        'isVariant'      => (bool) $attr->is_variant,
                        'selectedValues' => $attr->values->pluck('value'),
                    ];
                }),

                'allAttrs' => $this->attributes->map(function ($attr) {
                    $id = (string) Str::uuid();
                    $isNullAttributeId = $attr->attribute_id === null;

                    return [
                        'id'        => $isNullAttributeId ? $id : $attr->attribute_id,
                        'name'      => $attr->name,
                        'is_variant' => (bool) $attr->is_variant,
                        'values'    => $attr->values->map(
                            fn($value, $index) =>
                            [
                                'id'   => $isNullAttributeId ? $id . '-' . $index : $value->attribute_value_id ,
                                'name' => $value->value
                            ]
                        ),
                    ];
                }),


                'variants' => $this->whenLoaded('variants', function () {
                    return $this->variants->map(fn($variant) => [
                        'id'         => $variant->id,
                        'sku'        => $variant->sku,
                        'price'      => $variant->price,
                        'sale_price' => $variant->sale_price,
                        'published' => $variant->published,
                        'is_default' => $variant->is_default,
                        'description' => $variant->description,
                        'sale_end_date' => $variant->sale_end_date,
                        'sale_start_date' => $variant->sale_start_date,
                        'length' => formatNumber($variant->length),
                        'height' => formatNumber($variant->height),
                        'width' => formatNumber($variant->width),
                        'weight' => formatNumber($variant->weight),
                        'low_stock_threshold' => $variant->low_stock_threshold,
                        'manage_stock' => $variant->manage_stock,
                        'stock_quantity' => $variant->stock_quantity,
                        'thumbnail' => $variant->thumbnail,
                        'gtin' => $variant->gtin,
                        'attributes' => $variant->attributeValues->map(function ($val, $index) {
                            $attr = $val->productAttribute; // ✅ lấy trực tiếp quan hệ

                            if ($attr->attribute_id === null) {
                                $id = (string) Str::uuid();
                                return [
                                    'id'        =>  $id,
                                    'name'      => $attr->name,
                                    'valueId'   => "{$id}-{$index}",
                                    'valueName' => $val->value,
                                ];
                            }

                            return [
                                'id'        => $attr->attribute_id,
                                'name'      => $attr->name,
                                'valueId'   => $val->attribute_value_id,
                                'valueName' => $val->value,
                            ];
                        })->values(),
                    ]);
                }),

            ]
        );
    }
}
