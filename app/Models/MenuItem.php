<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    // Izinkan Laravel mengisi kolom-kolom ini
    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'is_signature',
        'is_active'
    ];
}