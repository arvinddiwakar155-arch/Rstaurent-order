<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantTable extends Model
{
    protected $fillable = ['number', 'token'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // Wo order jo abhi paid nahi hua (customer abhi baitha hai)
    public function currentOrder(): ?Order
    {
        return $this->orders()->where('status', '!=', 'paid')->latest('id')->first();
    }

    public function customerUrl(): string
    {
        return url('/t/' . $this->token);
    }
}
