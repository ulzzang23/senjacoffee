<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'services';
    
    protected $fillable = [
        'nama',
        'deskripsi',
        'gambar',
        'harga'
    ];
    
    protected $casts = [
        'harga' => 'decimal:2'
    ];
}
