<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingRate extends Model
{
    protected $fillable = ['city', 'cost', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}