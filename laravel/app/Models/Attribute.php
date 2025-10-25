<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attribute extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'slug',
        'filter_type',
        'is_filterable',
        'sort_order',
        'published'
    ];

    protected $casts = [
        'is_filterable' => 'boolean',
        'published' => 'boolean',
    ];

    public function values()
    {
        return $this->hasMany(AttributeValue::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->sort_order)) {
                $maxSortOrder = static::withTrashed()->max('sort_order') ?? 0;
                $model->sort_order = $maxSortOrder + 1;
            }
        });
    }

    // public function getRouteKeyName()
    // {
    //     return 'id';
    // }
}
