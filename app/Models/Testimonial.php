<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'customer_name',
        'customer_role',
        'locality',
        'category',
        'rating',
        'review_text',
        'avatar_url',
        'video_url',
        'video_title',
        'is_video',
        'is_verified',
        'is_active',
        'sort_order',
    ];
}
