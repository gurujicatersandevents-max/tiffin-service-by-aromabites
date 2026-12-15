<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'name',
        'contact_no',
        'email',
        'street_address',
        'city',
        'district',
        'state',
        'country',
        'pin_code',
        'package_selection',
        'category',
        'combo',
        'tasting_slot',
        'description_allergies',
        'source_page',
        'status',
    ];

    public function notes()
    {
        return $this->hasMany(LeadNote::class)->orderBy('created_at', 'desc');
    }

    public function activities()
    {
        return $this->hasMany(LeadActivity::class)->orderBy('created_at', 'desc');
    }
}
