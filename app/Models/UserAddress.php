<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAddress extends Model
{
        use HasFactory;
        
        protected $table = "user_address"; 
        
        protected $fillable = [
        'first_name',
        'last_name',
        'address_one',
        'address_two',
        'country',
        'state',
        'city',
        'zip',
        'phone',
        'user_id',
    ];
}
