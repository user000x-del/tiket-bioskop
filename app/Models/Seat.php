<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    public function studio()
    {
        return $this->belongsTo(Studio::class);
    }
}
