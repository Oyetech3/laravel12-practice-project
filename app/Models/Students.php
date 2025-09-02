<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Students extends Model
{
    //
    use HasFactory;
    use SoftDeletes;

    //to hide
    // protected $hidden = [
    //     "name"
    // ]

    //query scope
    // public function scopeMale($query) {
    //     return $query->where('gender', 'm')
    //                     ->where('age', 24);
    // }
}
