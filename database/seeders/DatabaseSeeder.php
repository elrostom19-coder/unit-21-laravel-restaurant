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
        User::firstOrCreate(
            ['email' => 'admin@restaurant.test'],
            [
                'name' => 'Portal Admin',
                'password' => 'Admin@123',
                'email_verified_at' => now(),
            ]
        );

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
