<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class products extends Model
{
    // Allow mass assignment for these fields
    protected $fillable = [
        'name',
        'price',
        'qty',
        'category_id',
    ];
}
