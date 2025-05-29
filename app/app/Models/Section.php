<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    protected $fillable = ['order', 'text', 'newsitem_id'];

    public function newsitem()
    {
        return $this->belongsTo(Newsitem::class);
    }
}
