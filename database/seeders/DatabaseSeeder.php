<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\RestaurantTable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 5 sample tables
        foreach (range(1, 5) as $n) {
            RestaurantTable::firstOrCreate(['number' => (string) $n], ['token' => Str::random(12)]);
        }

        // Sample menu
        $menu = [
            ['Paneer Butter Masala', 'Main Course', 220],
            ['Dal Makhani', 'Main Course', 180],
            ['Butter Naan', 'Breads', 40],
            ['Jeera Rice', 'Rice', 120],
            ['Veg Biryani', 'Rice', 190],
            ['Masala Chai', 'Drinks', 30],
            ['Cold Coffee', 'Drinks', 90],
            ['Gulab Jamun', 'Dessert', 60],
        ];
        foreach ($menu as [$name, $cat, $price]) {
            MenuItem::firstOrCreate(['name' => $name], ['category' => $cat, 'price' => $price, 'is_available' => true]);
        }
    }
}
