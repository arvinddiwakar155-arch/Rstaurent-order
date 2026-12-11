<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'menu_item_id', 'name', 'price', 'quantity', 'status'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
