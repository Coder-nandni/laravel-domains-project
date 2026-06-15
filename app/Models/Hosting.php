<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hosting extends Model
{
    protected $fillable = [
    'hosting_name',
    'provider',
    'buy_date',
    'year_of_buy',
    'renew_date',
    'customer_id'
];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Days Left accessor (same like domain)
    public function getDaysLeftAttribute()
    {
        return \Carbon\Carbon::now()->diffInDays($this->expiry_date, false);
    }
}

