<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Catalogue extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'parent_id',
        'code',
        'name',
        'slug',
        'description',
        'content',
        'image',
        'banner',
        'seo_title',
        'seo_description',
        'position',
        'level',
        'is_featured',
        'published'
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'published' => 'boolean'
    ];

    public function parent()
    {
        return $this->belongsTo(Catalogue::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Catalogue::class, 'parent_id');
    }
}
