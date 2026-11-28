<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatchSendToClient extends Model
{
    use HasFactory;

    protected $table = "patches_send_to_client";

    public function patchSendToDetail()
    {

        return $this->hasMany(PatchSendToDetail::class, 'patches_send_to_client_id', 'id');
    }
}
