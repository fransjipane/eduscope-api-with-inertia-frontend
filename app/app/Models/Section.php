<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    public function newsitem()
    {
        return $this->belongsTo(Newsitem::class);
    }
}
