<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Link extends Model
{
    protected $fillable = ['url', 'text'];

    public function newsitems()
    {
        return $this->belongsToMany(Newsitem::class, 'newsitem_link');
    }
}
