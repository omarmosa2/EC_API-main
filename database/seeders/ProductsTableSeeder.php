<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\Product;

class ProductsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $faker = Faker::create(); 

    $products = [
        ['name' => 'Samsung Galaxy A54', 'description' => 'Smartphone with a 6.5-inch AMOLED display, Exynos 1380 chipset, and 50 MP camera', 'price' => 349.99, 'stock' => 50],
        ['name' => 'Apple MacBook Pro 13"', 'description' => 'Laptop with Apple M2 chip, 8GB RAM, and 512GB SSD storage', 'price' => 1299.99, 'stock' => 30],
        ['name' => 'Sony WH-1000XM5', 'description' => 'Wireless noise-cancelling headphones with 30 hours of battery life', 'price' => 399.99, 'stock' => 100],
        ['name' => 'Samsung 55" QLED TV', 'description' => '4K Smart TV with Quantum Dot technology, HDR support, and Alexa built-in', 'price' => 799.99, 'stock' => 20],
        ['name' => 'Dell XPS 15', 'description' => 'Laptop with Intel Core i7, 16GB RAM, and 1TB SSD storage', 'price' => 1899.99, 'stock' => 40],
        ['name' => 'GoPro HERO10', 'description' => 'Action camera with 5.3K video, HyperSmooth 4.0 stabilization, and waterproof design', 'price' => 499.99, 'stock' => 60],
        ['name' => 'Nintendo Switch OLED', 'description' => 'Handheld gaming console with 7-inch OLED screen, includes Joy-Con controllers', 'price' => 349.99, 'stock' => 70],
        ['name' => 'Apple Watch Series 8', 'description' => 'Smartwatch with 45mm display, health monitoring features, and GPS', 'price' => 399.99, 'stock' => 80],
        ['name' => 'JBL Charge 5', 'description' => 'Portable Bluetooth speaker with 20 hours of playtime and IP67 waterproof rating', 'price' => 179.99, 'stock' => 90],
        ['name' => 'Canon EOS Rebel T7', 'description' => 'DSLR camera with 24.1 MP sensor, 1080p video, and Wi-Fi connectivity', 'price' => 499.99, 'stock' => 50],
    ];

    foreach ($products as $product) {
        Product::create([
            'name' => $product['name'],
            'description' => $product['description'],
            'price' => $product['price'],
            'stock' => $product['stock'],
        ]);
    }
}

}
