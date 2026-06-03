<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\GroceryItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin/demo user
        $user = User::create([
            'name'     => 'Juan dela Cruz',
            'email'    => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'address'  => 'Manila, Philippines',
            'gender'   => 'Male',
            'phone'    => '09123456789',
        ]);

        // Create sample grocery items
        $items = [
            ['item_name' => 'Rice', 'category' => 'Grains & Pasta', 'quantity' => 5, 'unit' => 'kg', 'estimated_price' => 250.00],
            ['item_name' => 'Eggs', 'category' => 'Dairy', 'quantity' => 1, 'unit' => 'dozen', 'estimated_price' => 120.00],
            ['item_name' => 'Milk', 'category' => 'Dairy', 'quantity' => 2, 'unit' => 'L', 'estimated_price' => 90.00],
            ['item_name' => 'Chicken', 'category' => 'Meat & Seafood', 'quantity' => 1, 'unit' => 'kg', 'estimated_price' => 180.00],
            ['item_name' => 'Tomatoes', 'category' => 'Vegetables', 'quantity' => 500, 'unit' => 'g', 'estimated_price' => 40.00, 'is_purchased' => true],
            ['item_name' => 'Coke 1.5L', 'category' => 'Beverages', 'quantity' => 2, 'unit' => 'bottle', 'estimated_price' => 85.00],
        ];

        foreach ($items as $item) {
            GroceryItem::create(array_merge(['user_id' => $user->id, 'is_purchased' => false], $item));
        }

        // Create a second demo user
        User::create([
            'name'     => 'Maria Santos',
            'email'    => 'maria@gmail.com',
            'password' => Hash::make('password'),
            'gender'   => 'Female',
        ]);
    }
}
