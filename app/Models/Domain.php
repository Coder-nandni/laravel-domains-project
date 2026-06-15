<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Domain extends Model
{
    protected $fillable = [
        'customer_id',
        'domain_name',
        'buy_date',
        'year_of_buy',
        'renew_date', // ⚠️ MUST
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}

