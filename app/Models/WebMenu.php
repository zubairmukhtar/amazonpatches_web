<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebMenu extends Model
{
    use HasFactory;


    public function subMenu()
    {
        return $this->hasMany(WebMenu::class, 'parent_id', 'id')->where('status', 1)->orderBy('sort', 'asc');
    }
}
