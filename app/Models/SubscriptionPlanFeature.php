<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPlanFeature extends Model
{
    protected $fillable = [
        'plan_id',
        'feature_text',
        'is_included',
        'sort_order',
    ];
}
