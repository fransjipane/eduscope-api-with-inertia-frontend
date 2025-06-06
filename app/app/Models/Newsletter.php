<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Newsletter extends Model
{
    public function newsitems()
    {
        return $this->hasMany(Newsitem::class);
    }

    public function categories(){
        return $this->belongsToMany(Category::class, 'newsletter_category');
    }
}
