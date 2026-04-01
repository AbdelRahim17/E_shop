<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category_id' => 1,
                'name' => 'Wireless Headphones',
                'description' => 'High-quality wireless headphones with noise cancellation. Perfect for music lovers.',
                'price' => 99.99,
                'stock_quantity' => 50,
                'image' => 'headphones.jpg',  // اسم الصورة في المجلد
                'is_featured' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Smart Watch',
                'description' => 'Track your fitness, receive notifications, and stay connected.',
                'price' => 199.99,
                'stock_quantity' => 30,
                'image' => 'watch.jpg',
                'is_featured' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Cotton T-Shirt',
                'description' => 'Comfortable 100% cotton t-shirt available in multiple sizes.',
                'price' => 19.99,
                'stock_quantity' => 100,
                'image' => 'tshirt.jpg',
                'is_featured' => false,
            ],
            [
                'category_id' => 3,
                'name' => 'Programming Book',
                'description' => 'Learn web development with this comprehensive guide covering all modern technologies.',
                'price' => 49.99,
                'stock_quantity' => 25,
                'image' => 'book.jpg',
                'is_featured' => true,
            ],
            [
                'category_id' => 4,
                'name' => 'Desk Lamp',
                'description' => 'Modern LED desk lamp with adjustable brightness and color temperature.',
                'price' => 29.99,
                'stock_quantity' => 40,
                'image' => 'lamp.jpg',
                'is_featured' => false,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}