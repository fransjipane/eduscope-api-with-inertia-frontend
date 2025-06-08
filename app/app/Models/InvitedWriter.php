<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvitedWriter extends Model
{
    public $timestamps = false;

    protected $fillable = ['email', 'token'];
}
