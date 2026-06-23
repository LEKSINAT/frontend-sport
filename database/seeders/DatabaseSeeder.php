<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Shop Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Demo Customer',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '012345678',
                'address' => 'Phnom Penh',
            ]
        );

        $catalog = [
            'Shoes' => [
                ['Runner Pro Shoes', 59.99, 24, 'Comfortable sport shoes for daily training.'],
                ['Street Classic Sneakers', 45.50, 18, 'Clean sneakers for casual outfits.'],
            ],
            'Clothes' => [
                ['Dry Fit T-Shirt', 15.00, 80, 'Lightweight shirt for hot weather.'],
                ['Training Hoodie', 32.00, 30, 'Soft hoodie for gym and travel.'],
            ],
            'Accessories' => [
                ['Sport Water Bottle', 8.50, 120, 'Reusable bottle for workouts.'],
                ['Gym Backpack', 28.75, 22, 'Durable backpack with shoe compartment.'],
            ],
        ];

        $productImages = [
            'runner-pro-shoes' => url('images/products/runner-pro-shoes.svg'),
            'street-classic-sneakers' => url('images/products/street-classic-sneakers.svg'),
            'dry-fit-t-shirt' => url('images/products/dry-fit-t-shirt.svg'),
            'training-hoodie' => url('images/products/training-hoodie.svg'),
            'sport-water-bottle' => url('images/products/sport-water-bottle.svg'),
            'gym-backpack' => url('images/products/gym-backpack.svg'),
        ];

        foreach ($catalog as $categoryName => $products) {
            $category = Category::updateOrCreate(
                ['slug' => Str::slug($categoryName)],
                [
                    'name' => $categoryName,
                    'description' => 'Shop '.$categoryName.' products.',
                    'is_active' => true,
                ]
            );

            foreach ($products as [$name, $price, $stock, $description]) {
                Product::updateOrCreate(
                    ['slug' => Str::slug($name)],
                    [
                        'category_id' => $category->id,
                        'name' => $name,
                        'description' => $description,
                        'price' => $price,
                        'stock' => $stock,
                        'image' => $productImages[Str::slug($name)] ?? null,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
