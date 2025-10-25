<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Brand extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'created_by',
        'code',
        'name',
        'slug',
        'logo',
        'description',
        'website_url',
        'seo_title',
        'seo_description',
        'is_featured',
        'published'
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'published' => 'boolean',
    ];
}
