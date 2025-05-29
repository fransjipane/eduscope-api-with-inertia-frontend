<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['title', 'weight'];

    public function newsitems()
    {
        return $this->hasMany(Newsitem::class);
    }
}
