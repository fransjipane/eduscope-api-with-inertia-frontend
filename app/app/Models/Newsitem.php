<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Newsitem extends Model
{
    public function letter()
    {
        $this->belongsTo(Newsletter::class);
    }

    public function writer()
    {
        $this->belongsTo(User::class);
    }

    public function category()
    {
        $this->belongsTo(Category::class);
    }

    public function links()
    {
        $this->belongsToMany(Link::class);
    }
}
