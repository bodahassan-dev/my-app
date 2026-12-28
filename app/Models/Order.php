<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['user_id', 'customer_name', 'email', 'phone', 'address', 'total', 'status', 'payment_method', 'discount', 'coupon_code'];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}