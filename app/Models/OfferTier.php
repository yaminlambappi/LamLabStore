<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfferTier extends Model
{
    protected $fillable = ['booking_key', 'name', 'format', 'summary', 'price', 'monthly', 'from', 'delivery', 'sort_order'];
}
