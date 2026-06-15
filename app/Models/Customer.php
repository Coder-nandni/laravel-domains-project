<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Customer extends Model
{
    protected $table = 'customers';

    protected $fillable = [
    'company_name',
    'contact_person',
    'mobile',
    'state',
    'city',
    'pincode',
    'gst'
];
public function customer()
{
    return $this->belongsTo(Customer::class);
}
}
