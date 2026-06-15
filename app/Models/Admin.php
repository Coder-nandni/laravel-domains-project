<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable
{
    use HasRoles;

    protected $table = 'admins';

    protected $fillable = [
        'username',
        'email',
        'password',
    ];

    protected $guard_name = 'admin';
}