<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Meal;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['name' => 'Portal Admin', 'email' => 'admin@restaurant.test', 'password' => 'Admin@123', 'role' => 'admin'],
            ['name' => 'Restaurant Owner', 'email' => 'owner@restaurant.test', 'password' => 'Owner@123', 'role' => 'owner'],
            ['name' => 'Demo Student', 'email' => 'student@restaurant.test', 'password' => 'Student@123', 'role' => 'student'],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => $account['password'],
                    'role' => $account['role'],
                    'email_verified_at' => now(),
                ]
            );
        }

        $menu = [
            'Starters' => [
                ['Hummus with Olive Oil', 4.50],
                ['Grilled Halloumi', 6.00],
            ],
            'Main Courses' => [
                ['Chicken Shawarma Plate', 12.75],
                ['Beef Kofta with Rice', 14.50],
                ['Vegetable Tagine', 11.00],
            ],
            'Desserts' => [
                ['Basbousa', 3.75],
                ['Chocolate Mousse', 4.25],
            ],
            'Drinks' => [
                ['Fresh Lemon Mint Juice', 2.50],
                ['Arabic Coffee', 1.75],
            ],
        ];

        foreach ($menu as $categoryName => $meals) {
            $category = Category::firstOrCreate(['name' => $categoryName]);

            foreach ($meals as [$name, $price]) {
                Meal::firstOrCreate(
                    ['category_id' => $category->id, 'name' => $name],
                    ['price' => $price]
                );
            }
        }
    }
}
