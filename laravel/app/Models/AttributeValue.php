<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AttributeValue extends Model
{
    protected $fillable = [
        'attribute_id',
        'value',
        'slug',
        'is_default',
        'sort_order'
    ];

    protected $casts = [
        'is_default' => 'boolean'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $slug = Str::slug($model->value);

                $originalSlug = $slug;
                $i = 1;

                while (
                    static::where('attribute_id', $model->attribute_id)
                    ->where('slug', $slug)
                    ->exists()
                ) {
                    $slug = $originalSlug . '-' . $i++;
                }

                $model->slug = $slug;
            }
        });
    }
}
