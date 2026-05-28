<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'invoice_number', 'customer_name', 'customer_phone',
        'order_type', 'table_number', 'address',
        'subtotal', 'shipping_fee', 'tax', 'total',
        'payment_method', 'status'
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}