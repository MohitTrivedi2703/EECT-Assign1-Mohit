<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Classic T-Shirt',
            'description' => 'A comfortable and stylish classic t-shirt.',
            'price' => 19.99,
            'image' => 'https://via.placeholder.com/640x480.png/00ff77?text=T-Shirt'
        ]);

        Product::create([
            'name' => 'Denim Jeans',
            'description' => 'High-quality denim jeans for everyday wear.',
            'price' => 49.99,
            'image' => 'https://via.placeholder.com/640x480.png/0000ff?text=Jeans'
        ]);

        Product::create([
            'name' => 'Leather Jacket',
            'description' => 'A cool and durable leather jacket.',
            'price' => 129.99,
            'image' => 'https://via.placeholder.com/640x480.png/ff0000?text=Jacket'
        ]);
    }
}