<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'type',
        'discount_value',
        'max_discount_value',
        'min_order_value',
        'usage_limit',
        'usage_limit_per_user',
        'applies_to',
        'start_date',
        'end_date',
        'published'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'published' => 'boolean'
    ];
}
