<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatchesQuote extends Model
{
    use HasFactory;

    protected $fillable = [
        'width',
        'height',
        'embroidered',
        'quantity',
        'name',
        'email',
        'phone',
        'instruction',
        'budget',
        'image',
        'status',
        'user_id'
    ];
}
