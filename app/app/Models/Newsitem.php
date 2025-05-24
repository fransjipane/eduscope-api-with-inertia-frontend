<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Newsitem extends Model
{
    public function letter()
    {
        return  $this->belongsTo(Newsletter::class);
    }

    public function writer()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function sections()
    {
        return $this->hasMany(Section::class)->orderBy('order');
    }

    public function links()
    {
        return $this->belongsToMany(Link::class);
    }
}
