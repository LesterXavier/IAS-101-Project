<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * SIMPLIFIED USER MODEL
 * Just the essentials
 */
class User extends Authenticatable
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'two_factor_secret',
        'two_factor_enabled',
    ];
    
    protected $hidden = [
        'password',
        'two_factor_secret',
    ];
    
    protected $casts = [
        'two_factor_enabled' => 'boolean',
    ];
}
