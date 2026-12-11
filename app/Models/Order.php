<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['restaurant_table_id', 'status', 'payment_method', 'paid_at'];

    protected $casts = ['paid_at' => 'datetime'];

    public function table()
    {
        return $this->belongsTo(RestaurantTable::class, 'restaurant_table_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Bill total (cancelled items ginti me nahi)
    public function getTotalAttribute(): float
    {
        return (float) $this->items
            ->where('status', '!=', 'cancelled')
            ->sum(fn ($i) => $i->price * $i->quantity);
    }
}
