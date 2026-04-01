<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics', 'slug' => 'electronics', 'description' => 'Latest gadgets and electronics'],
            ['name' => 'Clothing', 'slug' => 'clothing', 'description' => 'Fashion and apparel'],
            ['name' => 'Books', 'slug' => 'books', 'description' => 'Best selling books'],
            ['name' => 'Home & Garden', 'slug' => 'home-garden', 'description' => 'Home decor and garden supplies'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}