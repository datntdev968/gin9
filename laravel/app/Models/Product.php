<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'brand_id',
        'name',
        'slug',
        'sku',
        'gtin',
        'price',
        'sale_price',
        'sale_start_date',
        'sale_end_date',
        'thumbnail',
        'video',
        'type',
        'stock_status',
        'stock_quantity',
        'manage_stock',
        'weight',
        'width',
        'height',
        'length',
        'max_per_order',
        'low_stock_threshold',
        'is_featured',
        'published',
        'excerpt',
        'description',
        'meta_title',
        'meta_description'
    ];

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function catalogues()
    {
        return $this->belongsToMany(Catalogue::class);
    }

    public function attributes()
    {
        return $this->hasMany(ProductAttribute::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'product_tags');
    }

    public function linkedProducts()
    {
        return $this->belongsToMany(
            Product::class,           // model liên kết
            'product_relations',        // bảng trung gian
            'product_id',             // khóa ngoại trỏ từ bảng này
            'related_product_id'      // khóa ngoại trỏ đến bảng kia
        );
    }

    public function collections()
    {
        return $this->belongsToMany(Collection::class);
    }

    public function labels()
    {
        return $this->belongsToMany(Label::class);
    }

    protected $casts = [
        'sale_start_date'       => 'datetime',
        'sale_end_date'         => 'datetime',
        'manage_stock'          => 'boolean',
        'is_featured'           => 'boolean',
        'published'             => 'boolean'
    ];
}
