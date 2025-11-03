<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coffee extends Model
{
    protected $fillable = [
        'name',
        'description',
        'category',
        'price',
        'status',
        'image'
    ];

    protected $casts = [
        'price' => 'decimal:2'
    ];
}
