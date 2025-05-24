<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public function newsitems()
    {
        return $this->hasMany(Newsitem::class);
    }
}
