<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Newsletter extends Model
{
    protected $fillable = ['categories', 'status', 'send_at', 'updated_at'];

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'newsletter_category');
    }
}
