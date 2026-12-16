<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Meal;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Portal Admin',
            'email' => 'admin@restaurant.test',
            'password' => Hash::make('Admin@123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Restaurant Owner',
            'email' => 'owner@restaurant.test',
            'password' => Hash::make('Owner@123'),
            'role' => 'owner',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Demo Student',
            'email' => 'student@restaurant.test',
            'password' => Hash::make('Student@123'),
            'role' => 'student',
            'email_verified_at' => now(),
        ]);

        $starters = Category::create(['name' => 'Starters']);
        $mains = Category::create(['name' => 'Main Courses']);
        $desserts = Category::create(['name' => 'Desserts']);
        $drinks = Category::create(['name' => 'Drinks']);

        $meals = [
            [$starters, 'Hummus with Olive Oil', 4.50],
            [$starters, 'Grilled Halloumi', 6.00],
            [$mains, 'Chicken Shawarma Plate', 12.75],
            [$mains, 'Beef Kofta with Rice', 14.50],
            [$mains, 'Vegetable Tagine', 11.00],
            [$desserts, 'Basbousa', 3.75],
            [$desserts, 'Chocolate Mousse', 4.25],
            [$drinks, 'Fresh Lemon Mint Juice', 2.50],
            [$drinks, 'Arabic Coffee', 1.75],
        ];

        foreach ($meals as [$category, $name, $price]) {
            Meal::create([
                'category_id' => $category->id,
                'name' => $name,
                'price' => $price,
            ]);
        }
    }
}
