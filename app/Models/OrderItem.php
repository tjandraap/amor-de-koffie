<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 
        'menu_name', 
        'menu_price', 
        'quantity', 
        'subtotal'
    ];

    // Relasi: Item ini milik Order mana
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}