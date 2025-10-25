<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Collection extends Model
{

    use SoftDeletes;
    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_featured',
        'image',
        'sort_order',
        'published'
    ];

    protected $casts = [
        'published' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function scopeIsPublish($query)
    {
        return $query->where('published', true);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name);
            }

            if (empty($model->sort_order)) {
                $maxSortOrder = static::withTrashed()->max('sort_order') ?? 0;
                $model->sort_order = $maxSortOrder + 1;
            }
        });
    }
}
