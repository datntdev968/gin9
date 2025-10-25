<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'sku',
        'gtin',
        'thumbnail',
        'price',
        'sale_price',
        'stock_quantity',
        'manage_stock',
        'low_stock_threshold',
        'weight',
        'width',
        'height',
        'length',
        'sale_start_date',
        'sale_end_date',
        'description',
        'is_default',
        'published'
    ];

    protected $casts = [
        'manage_stock' => 'boolean',
        'is_default' => 'boolean',
        'published' => 'boolean',
        'sale_start_date' => 'datetime',
        'sale_end_date' => 'datetime'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function attributeValues()
    {
        return $this->belongsToMany(
            ProductAttributeValue::class,      // Model liên kết
            'product_variant_values',          // Bảng pivot
            'product_variant_id',              // Khóa ngoại của biến thể trong bảng pivot
            'product_attribute_value_id'       // Khóa ngoại của giá trị thuộc tính trong bảng pivot
        );
    }
}
