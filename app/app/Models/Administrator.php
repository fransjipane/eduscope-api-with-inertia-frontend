<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Administrator extends Model
{
    public function user()
    {
        $this->belongsTo(User::class);
    }
}
