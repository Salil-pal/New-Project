<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class category extends Model
{
    protected $fillable = [
        'name','slug','description','image','is_active','is_popular'
    ];
}
