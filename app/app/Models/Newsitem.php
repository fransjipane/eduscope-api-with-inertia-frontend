<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Newsitem extends Model
{

    protected $fillable = ['title', 'category_id', 'image_url', 'image_alt', 'sections', 'writer_id', 'status', 'admin_comment',];
    protected $appends = ['storage_url'];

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
        return $this->belongsToMany(Link::class, 'newsitem_link');
    }

    protected function storageUrl(): Attribute
    {
        return new Attribute(
            get: fn () => asset('storage/' . $this->image_url),
        );
    }
}
