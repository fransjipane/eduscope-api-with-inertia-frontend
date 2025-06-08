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

    public function newsletters()
    {
        return $this->belongsToMany(Newsletter::class, 'newsletter_category');
    }
}
