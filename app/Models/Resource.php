<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    use HasFactory;

    protected $fillable = ['id', 'heading', 'image','status'];

    // Correct the table name declaration
    protected $table = 'resources';


    public function resource_media(){

        return $this->hasMany(ResourceMedia::class);
    }

}
